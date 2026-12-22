<?php
/**
 * 40 Built-in Professional ID Card Background Templates
 * 20 Landscape (340x215) + 20 Portrait (215x340)
 * Inspired by clean geometric, curved wave, and diagonal ribbon styles.
 */
function getDefaultBackgrounds(): array {
    $palettes = [
        ['Azure Wave',       '#1D4ED8', '#38BDF8', '#F8FAFC'],
        ['Emerald Geometric','#047857', '#84CC16', '#FFFFFF'],
        ['Ocean Ribbon',     '#0284C7', '#BAE6FD', '#FFFFFF'],
        ['Royal Blue Arc',   '#1E3A8A', '#60A5FA', '#FDFBF7'],
        ['Crimson Executive','#B91C1C', '#FCA5A5', '#FFFFFF'],
        ['Teal Prism',       '#0F766E', '#2DD4BF', '#F0FDFA'],
        ['Indigo Diagonal',  '#3730A3', '#818CF8', '#EEF2FF'],
        ['Amber Classic',    '#B45309', '#FBBF24', '#FAF5EB'],
        ['Violet Modern',    '#6D28D9', '#C084FC', '#FAF5FF'],
        ['Slate Corporate',  '#1E293B', '#64748B', '#F8FAFC'],
        ['Rose Curve',       '#BE123C', '#FB7185', '#FFF1F2'],
        ['Forest Split',     '#166534', '#4ADE80', '#F0FDF4'],
        ['Cobalt Tech',      '#1E40AF', '#22D3EE', '#F0F9FF'],
        ['Maroon Gold',      '#881337', '#F59E0B', '#FFFDF9'],
        ['Cyan Breeze',      '#0E7490', '#67E8F9', '#ECFEFF'],
        ['Plum Gradient',    '#701A75', '#E879F9', '#FDF4FF'],
        ['Navy Crimson',     '#0F172A', '#DC2626', '#FDFBF7'],
        ['Mint Fresh',       '#059669', '#6EE7B7', '#FFFFFF'],
        ['Steel Blue',       '#334155', '#38BDF8', '#F1F5F9'],
        ['Sunset Coral',     '#C2410C', '#FB923C', '#FFF7ED'],
    ];

    $list = [];

    // 20 Landscape Templates (340 x 215)
    foreach ($palettes as $idx => [$name, $c1, $c2, $bg]) {
        $style = $idx % 4;
        if ($style === 0) {
            // Smooth top & bottom curved waves
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 215'><rect width='340' height='215' fill='{$bg}'/><path d='M0,0 L340,0 L340,56 Q170,84 0,48 Z' fill='{$c2}' opacity='0.65'/><path d='M0,0 L340,0 L340,46 Q170,74 0,40 Z' fill='{$c1}'/><path d='M0,196 Q170,176 340,198 L340,215 L0,215 Z' fill='{$c1}'/></svg>";
        } elseif ($style === 1) {
            // Geometric polygon corners
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 215'><rect width='340' height='215' fill='{$bg}'/><polygon points='0,0 340,0 340,42 180,68 0,46' fill='{$c1}'/><polygon points='0,0 210,0 120,56 0,38' fill='{$c2}' opacity='0.45'/><polygon points='0,215 110,185 0,170' fill='{$c2}' opacity='0.8'/><polygon points='210,215 340,182 340,215' fill='{$c1}'/></svg>";
        } elseif ($style === 2) {
            // Diagonal ribbon accent
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 215'><rect width='340' height='215' fill='{$bg}'/><rect width='340' height='50' fill='{$c1}'/><polygon points='250,0 340,0 340,130 200,215 155,215' fill='{$c2}' opacity='0.3'/><rect y='205' width='340' height='10' fill='{$c1}'/></svg>";
        } else {
            // Clean dual-tone arc
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 340 215'><rect width='340' height='215' fill='{$bg}'/><circle cx='310' cy='25' r='85' fill='{$c2}' opacity='0.35'/><path d='M0,0 L340,0 L340,54 L0,54 Z' fill='{$c1}'/><rect y='54' width='340' height='4' fill='{$c2}'/><rect y='205' width='340' height='10' fill='{$c1}'/></svg>";
        }
        $list[] = [
            'name'        => $name . ' (Landscape)',
            'orientation' => 'landscape',
            'image_url'   => 'data:image/svg+xml;base64,' . base64_encode($svg)
        ];
    }

    // 20 Portrait Templates (215 x 340)
    foreach ($palettes as $idx => [$name, $c1, $c2, $bg]) {
        $style = $idx % 4;
        if ($style === 0) {
            // Smooth top & bottom curved waves (Portrait)
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 215 340'><rect width='215' height='340' fill='{$bg}'/><path d='M0,0 L215,0 L215,78 Q107,108 0,72 Z' fill='{$c2}' opacity='0.65'/><path d='M0,0 L215,0 L215,66 Q107,96 0,60 Z' fill='{$c1}'/><path d='M0,315 Q107,292 215,318 L215,340 L0,340 Z' fill='{$c1}'/></svg>";
        } elseif ($style === 1) {
            // Geometric polygon corners (Portrait)
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 215 340'><rect width='215' height='340' fill='{$bg}'/><polygon points='0,0 215,0 215,62 107,88 0,62' fill='{$c1}'/><polygon points='0,0 135,0 80,75 0,52' fill='{$c2}' opacity='0.45'/><polygon points='0,340 85,310 0,295' fill='{$c2}' opacity='0.8'/><polygon points='115,340 215,305 215,340' fill='{$c1}'/></svg>";
        } elseif ($style === 2) {
            // Diagonal ribbon accent (Portrait)
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 215 340'><rect width='215' height='340' fill='{$bg}'/><rect width='215' height='68' fill='{$c1}'/><polygon points='140,0 215,0 215,190 95,340 55,340' fill='{$c2}' opacity='0.28'/><rect y='326' width='215' height='14' fill='{$c1}'/></svg>";
        } else {
            // Clean dual-tone arc (Portrait)
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 215 340'><rect width='215' height='340' fill='{$bg}'/><circle cx='185' cy='40' r='75' fill='{$c2}' opacity='0.35'/><rect width='215' height='68' fill='{$c1}'/><rect y='68' width='215' height='5' fill='{$c2}'/><rect y='326' width='215' height='14' fill='{$c1}'/></svg>";
        }
        $list[] = [
            'name'        => $name . ' (Portrait)',
            'orientation' => 'portrait',
            'image_url'   => 'data:image/svg+xml;base64,' . base64_encode($svg)
        ];
    }

    return $list;
}

function getDefaultCardLayout(string $orientation = 'landscape'): array {
    if ($orientation === 'portrait') {
        return [
            'school_name'   => ['x' => 12, 'y' => 10,  'size' => 13, 'color' => '#FFFFFF', 'bold' => true,  'visible' => true],
            'school_addr'   => ['x' => 12, 'y' => 28,  'size' => 9,  'color' => '#E2E8F0', 'bold' => false, 'visible' => true],
            'custom_text'   => ['x' => 12, 'y' => 44,  'size' => 9,  'color' => '#FDE047', 'bold' => true,  'visible' => true, 'text' => 'IDENTITY CARD'],
            'photo'         => ['x' => 68, 'y' => 78,  'size' => 78, 'color' => '#1E3A8A', 'bold' => false, 'visible' => true],
            'unique_id'     => ['x' => 58, 'y' => 172, 'size' => 10, 'color' => '#DC2626', 'bold' => true,  'visible' => true],
            'name'          => ['x' => 16, 'y' => 190, 'size' => 13, 'color' => '#0F172A', 'bold' => true,  'visible' => true],
            'father_name'   => ['x' => 16, 'y' => 210, 'size' => 9,  'color' => '#334155', 'bold' => false, 'visible' => true],
            'mother_name'   => ['x' => 16, 'y' => 224, 'size' => 9,  'color' => '#334155', 'bold' => false, 'visible' => true],
            'dob'           => ['x' => 16, 'y' => 238, 'size' => 9,  'color' => '#334155', 'bold' => false, 'visible' => true],
            'class_section' => ['x' => 16, 'y' => 252, 'size' => 9,  'color' => '#1E3A8A', 'bold' => true,  'visible' => true],
            'roll_number'   => ['x' => 120,'y' => 252, 'size' => 9,  'color' => '#DC2626', 'bold' => true,  'visible' => true],
            'mobile'        => ['x' => 16, 'y' => 266, 'size' => 9,  'color' => '#334155', 'bold' => false, 'visible' => true],
            'blood_group'   => ['x' => 140,'y' => 266, 'size' => 9,  'color' => '#DC2626', 'bold' => true,  'visible' => true],
            'address'       => ['x' => 16, 'y' => 282, 'size' => 8,  'color' => '#475569', 'bold' => false, 'visible' => true],
            'qr_code'       => ['x' => 158,'y' => 274, 'size' => 44, 'color' => '#0F172A', 'bold' => false, 'visible' => true],
        ];
    }

    return [
        'school_name'   => ['x' => 12,  'y' => 8,   'size' => 13, 'color' => '#FFFFFF', 'bold' => true,  'visible' => true],
        'school_addr'   => ['x' => 12,  'y' => 25,  'size' => 9,  'color' => '#E2E8F0', 'bold' => false, 'visible' => true],
        'custom_text'   => ['x' => 230, 'y' => 12,  'size' => 9,  'color' => '#FDE047', 'bold' => true,  'visible' => true, 'text' => 'STUDENT ID'],
        'photo'         => ['x' => 14,  'y' => 64,  'size' => 74, 'color' => '#1E3A8A', 'bold' => false, 'visible' => true],
        'unique_id'     => ['x' => 14,  'y' => 154, 'size' => 9,  'color' => '#DC2626', 'bold' => true,  'visible' => true],
        'name'          => ['x' => 102, 'y' => 64,  'size' => 13, 'color' => '#0F172A', 'bold' => true,  'visible' => true],
        'father_name'   => ['x' => 102, 'y' => 83,  'size' => 10, 'color' => '#334155', 'bold' => false, 'visible' => true],
        'mother_name'   => ['x' => 102, 'y' => 98,  'size' => 10, 'color' => '#334155', 'bold' => false, 'visible' => true],
        'dob'           => ['x' => 102, 'y' => 113, 'size' => 10, 'color' => '#334155', 'bold' => false, 'visible' => true],
        'class_section' => ['x' => 102, 'y' => 128, 'size' => 10, 'color' => '#1E3A8A', 'bold' => true,  'visible' => true],
        'roll_number'   => ['x' => 205, 'y' => 128, 'size' => 10, 'color' => '#DC2626', 'bold' => true,  'visible' => true],
        'mobile'        => ['x' => 102, 'y' => 143, 'size' => 10, 'color' => '#334155', 'bold' => false, 'visible' => true],
        'blood_group'   => ['x' => 225, 'y' => 143, 'size' => 10, 'color' => '#DC2626', 'bold' => true,  'visible' => true],
        'address'       => ['x' => 14,  'y' => 172, 'size' => 9,  'color' => '#475569', 'bold' => false, 'visible' => true],
        'qr_code'       => ['x' => 282, 'y' => 150, 'size' => 44, 'color' => '#0F172A', 'bold' => false, 'visible' => true],
    ];
}
