<?php
declare(strict_types=1);

/** 12 canciones ficticias de prueba (una por estilo); una incluye HTML para probar el escape seguro. */
function canciones_prueba(): array
{
    return [
        ['id' => 1,  'title' => 'Highway to Hell',              'artist' => 'AC/DC',                   'style_slug' => 'rock',       'active' => true],
        ['id' => 2,  'title' => 'Pepa',                         'artist' => 'Óscar Aguilera (elrow)',  'style_slug' => 'techno',     'active' => true],
        ['id' => 3,  'title' => 'Fly Me to the Moon',           'artist' => 'Jazz Clásico',            'style_slug' => 'jazz',       'active' => true],
        ['id' => 4,  'title' => 'Me llaman calle',              'artist' => 'Manu Chao',               'style_slug' => 'mestizaje',  'active' => true],
        ['id' => 5,  'title' => 'Ein, Zwei, Polizei',           'artist' => 'Pyrut',                   'style_slug' => 'frenchcore', 'active' => true],
        ['id' => 6,  'title' => 'Nobody Said It Was Easy',      'artist' => 'Evil Activities',         'style_slug' => 'hardcore',   'active' => true],
        ['id' => 7,  'title' => 'Legalización',                 'artist' => 'Ska-P',                   'style_slug' => 'ska',        'active' => true],
        ['id' => 8,  'title' => 'Waka Waka',                    'artist' => 'Pop',                     'style_slug' => 'pop',        'active' => true],
        ['id' => 9,  'title' => '<b>8 líneas</b>',              'artist' => 'Violadores del Verso',    'style_slug' => 'hiphop',     'active' => true],
        ['id' => 10, 'title' => 'Sinfonía n.º 9 (2.º movimiento)', 'artist' => 'Beethoven',             'style_slug' => 'clasica',    'active' => true],
        ['id' => 11, 'title' => 'Welcome to Jamrock',           'artist' => 'Damian Marley',           'style_slug' => 'reggae',     'active' => true],
        ['id' => 12, 'title' => 'Zombie',                       'artist' => 'Ran-D',                   'style_slug' => 'hardstyle',  'active' => true],
    ];
}