<?php
// Compatibilidade com os conteúdos salvos antes da retirada da oferta.
function catalogActiveContent($content) {
    if (!is_array($content)) return $content;
    if (isset($content['cat_more'])) {
        $content['cat_more'] = array_values(array_filter($content['cat_more'], static function ($card) {
            return !in_array($card['texto'] ?? '', ['Malas e equipamentos', 'Mochilas e bolsas', 'Objetos de valor'], true);
        }));
    }
    if (isset($content['categorias'])) {
        foreach ($content['categorias'] as &$category) {
            if (($category['id'] ?? '') !== 'seguranca') continue;
            $category['descricao'] = str_replace(', rastreadores e tags.', ' e rastreadores.', $category['descricao']);
            $category['perguntas'] = array_values(array_filter($category['perguntas'], static function ($item) {
                return stripos($item['q'], 'tag localizadora') === false;
            }));
            foreach ($category['perguntas'] as &$question) {
                $question['a'] = str_replace('caminhões, bicicletas elétricas e tags.', 'caminhões e bicicletas elétricas.', $question['a']);
            }
            unset($question);
        }
        unset($category);
    }
    return $content;
}
