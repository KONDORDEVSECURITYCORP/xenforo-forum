<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$now = time();

// Clear existing nodes and forums
DB::statement('SET FOREIGN_KEY_CHECKS=0');
DB::table('xf_forum')->truncate();
DB::table('xf_category')->truncate();
DB::table('xf_node')->truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1');

$nodeId = 1;

function createCategory($id, $title, $description, $order, $lft, $rgt) {
    DB::table('xf_node')->insert([
        'node_id' => $id,
        'title' => $title,
        'description' => $description,
        'node_type_id' => 'Category',
        'parent_node_id' => 0,
        'display_order' => $order,
        'display_in_list' => 1,
        'lft' => $lft,
        'rgt' => $rgt,
        'depth' => 0,
        'style_id' => 0,
        'effective_style_id' => 0,
        'breadcrumb_data' => '[]',
        'navigation_id' => '',
        'effective_navigation_id' => '',
    ]);
    
    DB::table('xf_category')->insert([
        'node_id' => $id,
    ]);
}

function createForum($id, $parentId, $title, $description, $order, $lft, $rgt) {
    DB::table('xf_node')->insert([
        'node_id' => $id,
        'title' => $title,
        'description' => $description,
        'node_type_id' => 'Forum',
        'parent_node_id' => $parentId,
        'display_order' => $order,
        'display_in_list' => 1,
        'lft' => $lft,
        'rgt' => $rgt,
        'depth' => 1,
        'style_id' => 0,
        'effective_style_id' => 0,
        'breadcrumb_data' => '[]',
        'navigation_id' => '',
        'effective_navigation_id' => '',
    ]);
    
    DB::table('xf_forum')->insert([
        'node_id' => $id,
        'discussion_count' => 0,
        'message_count' => 0,
        'last_post_id' => 0,
        'last_post_date' => 0,
        'last_post_user_id' => 0,
        'last_post_username' => '',
        'last_thread_id' => 0,
        'last_thread_title' => '',
        'last_thread_prefix_id' => 0,
        'forum_type_id' => 'discussion',
        'type_config' => '[]',
        'moderate_threads' => 0,
        'moderate_replies' => 0,
        'allow_posting' => 1,
        'count_messages' => 1,
        'find_new' => 1,
        'allowed_watch_notifications' => 'all',
        'default_sort_order' => 'last_post_date',
        'default_sort_direction' => 'desc',
        'list_date_limit_days' => 0,
        'default_prefix_id' => 0,
        'require_prefix' => 0,
        'min_tags' => 0,
        'allow_index' => 'allow',
        'index_criteria' => '[]',
    ]);
}

// ============================================
// CATEGORÍA 1: CIBERSEGURIDAD
// ============================================
createCategory(1, 'Ciberseguridad', 'Todo sobre seguridad informatica, hacking etico y proteccion de sistemas', 10, 1, 22);

$cyberForums = [
    [2, 'Pentesting & Red Team', 'Tecnicas de penetration testing, metodologias de red team, herramientas y CTFs'],
    [3, 'Bug Bounty', 'Programas de recompensas, reportes de vulnerabilidades, HackerOne y Bugcrowd'],
    [4, 'Malware Analysis', 'Analisis de malware, ingenieria inversa, sandboxing y deteccion de amenazas'],
    [5, 'Network Security', 'Seguridad de redes, firewalls, IDS/IPS, VPNs y protocolos seguros'],
    [6, 'Web Security', 'OWASP Top 10, XSS, SQL Injection, CSRF, APIs y seguridad web'],
    [7, 'Cloud Security', 'AWS, Azure, GCP security, containers, Kubernetes y DevSecOps'],
    [8, 'Mobile Security', 'Seguridad en Android e iOS, analisis de APKs, jailbreak y root'],
    [9, 'Forensics & DFIR', 'Analisis forense digital, respuesta a incidentes, recuperacion de datos'],
    [10, 'OSINT', 'Inteligencia de fuentes abiertas, reconocimiento, footprinting'],
    [11, 'Cryptography', 'Criptografia moderna, blockchain, PKI, certificados'],
];

foreach ($cyberForums as $index => $forum) {
    createForum($forum[0], 1, $forum[1], $forum[2], ($index + 1) * 10, 2 + ($index * 2), 3 + ($index * 2));
}

// ============================================
// CATEGORÍA 2: CRACKING & REVERSING
// ============================================
createCategory(12, 'Cracking & Reversing', 'Ingenieria inversa, analisis de software, keygens y protecciones', 20, 23, 40);

$crackForums = [
    [13, 'Reverse Engineering', 'Tecnicas de reversing, desensamblado, debugging y analisis de binarios'],
    [14, 'Keygenning', 'Creacion de keygens, analisis de algoritmos de licencia y seriales'],
    [15, 'Unpacking', 'Desempaquetado de protectores, VMProtect, Themida, UPX y custom packers'],
    [16, 'Game Hacking', 'Cheats, trainers, memory editing, anti-cheat bypass y modding'],
    [17, 'Software Protection', 'Analisis de protecciones comerciales, dongles, online checks'],
    [18, 'Assembly & Low Level', 'Programacion en ensamblador x86/x64, ARM, shellcoding'],
    [19, 'Tools & Utilities', 'IDA Pro, Ghidra, x64dbg, OllyDbg, Cheat Engine'],
    [20, 'Tutorials & Guides', 'Tutoriales de cracking, guias paso a paso y recursos'],
];

foreach ($crackForums as $index => $forum) {
    createForum($forum[0], 12, $forum[1], $forum[2], ($index + 1) * 10, 24 + ($index * 2), 25 + ($index * 2));
}

// ============================================
// CATEGORÍA 3: PROGRAMACIÓN & DESARROLLO
// ============================================
createCategory(21, 'Programacion & Desarrollo', 'Desarrollo de software, scripting y automatizacion', 30, 41, 54);

$devForums = [
    [22, 'Python', 'Scripts, automatizacion, frameworks y librerias de Python'],
    [23, 'C/C++', 'Desarrollo en C y C++, sistemas, drivers y aplicaciones nativas'],
    [24, 'Web Development', 'HTML, CSS, JavaScript, frameworks frontend y backend'],
    [25, 'Exploit Development', 'Desarrollo de exploits, buffer overflows, ROP chains y shellcode'],
    [26, 'Automation & Scripting', 'PowerShell, Bash, batch scripting y automatizacion'],
    [27, 'Source Codes', 'Codigos fuente, proyectos open source y snippets utiles'],
];

foreach ($devForums as $index => $forum) {
    createForum($forum[0], 21, $forum[1], $forum[2], ($index + 1) * 10, 42 + ($index * 2), 43 + ($index * 2));
}

// ============================================
// CATEGORÍA 4: RECURSOS & DESCARGAS
// ============================================
createCategory(28, 'Recursos & Descargas', 'Herramientas, software, wordlists y recursos utiles', 40, 55, 66);

$resourcesForums = [
    [29, 'Tools & Software', 'Herramientas de hacking, utilidades y software especializado'],
    [30, 'Wordlists & Dictionaries', 'Diccionarios para cracking, fuzzing y bruteforce'],
    [31, 'eBooks & Documentation', 'Libros, papers, documentacion tecnica y whitepapers'],
    [32, 'Video Tutorials', 'Cursos en video, tutoriales y material audiovisual'],
    [33, 'VMs & Labs', 'Maquinas virtuales vulnerables, laboratorios y entornos de practica'],
];

foreach ($resourcesForums as $index => $forum) {
    createForum($forum[0], 28, $forum[1], $forum[2], ($index + 1) * 10, 56 + ($index * 2), 57 + ($index * 2));
}

// ============================================
// CATEGORÍA 5: COMUNIDAD
// ============================================
createCategory(34, 'Comunidad', 'Zona general, presentaciones y off-topic', 50, 67, 78);

$communityForums = [
    [35, 'Presentaciones', 'Presentate a la comunidad y conoce a otros miembros'],
    [36, 'Noticias & Actualidad', 'Ultimas noticias de ciberseguridad, data breaches y eventos'],
    [37, 'Dudas & Soporte', 'Preguntas generales, ayuda y soporte tecnico'],
    [38, 'Off-Topic', 'Conversaciones fuera de tema, humor y entretenimiento'],
    [39, 'Feedback & Sugerencias', 'Sugerencias para mejorar el foro y reportar bugs'],
];

foreach ($communityForums as $index => $forum) {
    createForum($forum[0], 34, $forum[1], $forum[2], ($index + 1) * 10, 68 + ($index * 2), 69 + ($index * 2));
}

echo "============================================\n";
echo "Categorias y foros creados exitosamente!\n";
echo "============================================\n";
echo "\n";
echo "CATEGORIAS CREADAS:\n";
echo "  [1] Ciberseguridad (10 foros)\n";
echo "  [2] Cracking & Reversing (8 foros)\n";
echo "  [3] Programacion & Desarrollo (6 foros)\n";
echo "  [4] Recursos & Descargas (5 foros)\n";
echo "  [5] Comunidad (5 foros)\n";
echo "\n";
echo "Total: 5 categorias, 34 foros\n";
echo "============================================\n";
