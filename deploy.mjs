import {Client} from 'basic-ftp';
import {execFileSync} from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
const home=path.join(process.env.LOCALAPPDATA,'AserNetFTP');
const password=execFileSync('powershell.exe',['-NoProfile','-Command', '$ErrorActionPreference="Stop"; $env:PSModulePath="$PSHOME/Modules"; $s=Get-Content "$env:LOCALAPPDATA/AserNetFTP/password.dpapi" | ConvertTo-SecureString; [Net.NetworkCredential]::new("",$s).Password'],{encoding:'utf8'}).trimEnd();
async function connect(){
 const c=new Client(30000);
 await c.access({host:'web-ded-268910a.kinghost.net',user:'asernet',password,secure:true});
 return c;
}

import {createHash} from 'node:crypto';
import {Writable,Readable} from 'node:stream';
import less from 'less';
import CleanCSS from 'clean-css';

const stateFile=home+'/deploy.json';
const state=JSON.parse(fs.readFileSync(stateFile));
const hash=b=>createHash('sha256').update(b).digest('hex');
const paths=execFileSync('git',['-c','core.quotepath=false','ls-files','-co','--exclude-standard','-z'],{encoding:'utf8',maxBuffer:16000000})
 .split('\0').filter(p=>/^(index\.php$|pagamento_mobile\.php$|robots\.txt$|sitemap\.xml$|(?:admin\/(?:pages|includes|scripts|styles|services|images)|pages|includes|services|scripts|styles|images)\/)/.test(p)
 && !/(^|\/)(\.|backup|bkp|node_modules|vendor|test|reset_senha)|[\r\n]/i.test(p)
 && /\.(php|js|css|less|html|xml|txt|png|jpe?g|gif|webp|svg|woff2?|ttf|ico)$/i.test(p)
 && fs.existsSync(p)&&fs.lstatSync(p).isFile());
const changed=p=>hash(fs.readFileSync(p))!==state[p]?.local;
const preview=process.argv.includes('--dry-run');
for(const root of ['','admin/']){
 if(!paths.some(p=>p.endsWith('.less')&&p.startsWith('admin/')===!!root&&changed(p)))continue;
 const file=root+'styles/style.min.less';
 const result=await less.render(fs.readFileSync(file,'utf8'),{filename:file});
 const css=new CleanCSS().minify(result.css);
 if(css.errors.length)throw Error(css.errors.join('\n'));
 fs.writeFileSync(root+'styles/style.min.css',css.styles);
}
const pending=paths.filter(changed);
const client=await connect();
try{
 if(await client.pwd()!=='/www'||!await client.size('index.php'))throw Error('Destino incorreto');
 const backup=home+'/backup-'+Date.now()+'/';
 const queue=new Map();
 async function remote(p){
  const parts=[];
  await client.downloadTo(new Writable({write(chunk,enc,done){parts.push(chunk);done()}}),p);
  return Buffer.concat(parts);
 }
 for(const p of pending){
  const data=fs.readFileSync(p);
  const old=state[p];
  if(old?.remote){
   const before=await remote(p);
   if(hash(before)!==old.remote&&!before.equals(data))throw Error('Produção mudou: '+p);
   if(!preview){
    fs.mkdirSync(path.dirname(backup+p),{recursive:true});
    fs.writeFileSync(backup+p,before);
   }
  }else{
   let dir=path.posix.dirname(p);
   let entries=await client.list('.');
   for(const segment of dir==='.'?[]:dir.split('/')){
    const item=entries.find(x=>x.name===segment);
    if(!item){entries=[];break}
    if(!item.isDirectory)throw Error(dir);
    await client.cd(segment);
    entries=await client.list();
   }
   await client.cd('/www');
   if(entries.some(x=>x.name===path.basename(p)))throw Error('Arquivo remoto sem referência: '+p);
  }
  console.log(p);
  queue.set(p,data);
 }
 if(!preview)for(const [p,data] of queue){
  await client.ensureDir('/www/'+path.posix.dirname(p));
  await client.cd('/www');
  const tmp=path.posix.join(path.posix.dirname(p),'.deploy-'+Date.now()+path.extname(p));
  await client.uploadFrom(Readable.from([data]),tmp);
  if(!(await remote(tmp)).equals(data))throw Error('Falha na transferência: '+p);
  await client.rename(tmp,p);
  state[p]={local:hash(data),remote:hash(data)};
  fs.writeFileSync(stateFile+'.tmp',JSON.stringify(state));
  fs.renameSync(stateFile+'.tmp',stateFile);
 }
 console.log('FTPS /www | '+(preview?'Simulação':'Publicados')+': '+queue.size);
}finally{client.close()}
