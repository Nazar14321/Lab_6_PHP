<?php

$x = "Hello World!";
$y = "Goodbye";

$menuBlock = 4;

$pages  = [
    ['slug' => 'index',  'label' => 'index'],
    ['slug' => 'world1', 'label' => 'world1'],
    ['slug' => 'world2', 'label' => 'world2'],
    ['slug' => 'world3', 'label' => 'world3'],
    ['slug' => 'world4', 'label' => 'world4'],
    ['slug' => 'world5', 'label' => 'world5'],
];

$menuItems = array_map(fn($p) => [
    'href'  => $p['slug'] . '.php',
    'label' => $p['label'],
], $pages);

$text1 = ["Gambling addiction demonstration"];
$text2 = ["I can’t stop winning"];
$text3 = ["I know when to stop"];
$text4 = ["Alternative worlds"];
$text5 = ["Can you lend some money?"];
$text6 = ["Where can I sell my kidney?"];
$text7 = ["SOS"];

$listUl = [
    'it`s time to stop it'
];

$listOl = [
    'There is no escape'
];

$links = [
    [
        'href'  => 'https://www.youtube.com/watch?v=dgY9_7xfAWw',
        'label' => 'Настав час робити закладинки'
    ]
];

$imageSrc   = 'assets/hq720.jpg';
$imageAlt   = 'bookmarkMap';
$useMapName = 'bookmarkMap';

$imageMapAreas = [
    [
        'shape'=>'rect',
        'coords'=>'10,10,230,90',
        'href'=>'https://youtu.be/dgY9_7xfAWw',
        'title'=>'Перша файна закладинка'
    ],
    [
        'shape'=>'rect',
        'coords'=>'230,10,480,90',
        'href'=>'https://youtu.be/_ecg1I_9Hkk',
        'title'=>'Друга файна закладинка'
    ],
];

/* --- додано для 9-го варіанта --- */
$playLabel   = 'Play';
$startLabel  = 'Start';
$stopLabel   = 'Stop';
$reloadLabel = 'Reload';
$closeLabel  = 'Close';
