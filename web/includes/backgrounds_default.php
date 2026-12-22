<?php
/**
 * 12 Built-in Professional ID Card Background Templates (SVG Data URIs)
 */
function getDefaultBackgrounds(): array {
    $templates = [
        [
            'name' => 'Royal Blue Wave',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FDFBF7"/><path d="M0,0 L340,0 L340,58 Q170,82 0,52 Z" fill="#1E3A8A"/><path d="M0,192 Q170,175 340,195 L340,215 L0,215 Z" fill="#DC2626"/></svg>'
        ],
        [
            'name' => 'Crimson Executive',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FFFFFF"/><rect width="340" height="54" fill="#111827"/><polygon points="0,54 340,54 340,66 0,58" fill="#DC2626"/><rect y="203" width="340" height="12" fill="#1E3A8A"/></svg>'
        ],
        [
            'name' => 'Emerald Scholar',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#F8FAFC"/><path d="M0,0 L340,0 L340,62 C240,80 100,40 0,62 Z" fill="#065F46"/><rect y="205" width="340" height="10" fill="#10B981"/></svg>'
        ],
        [
            'name' => 'Golden Cream Classic',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FAF5EB"/><rect x="6" y="6" width="328" height="203" fill="none" stroke="#B45309" stroke-width="2" rx="8"/><rect width="340" height="52" fill="#78350F"/><rect y="52" width="340" height="4" fill="#F59E0B"/></svg>'
        ],
        [
            'name' => 'Midnight Tech',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#0F172A"/><circle cx="310" cy="30" r="65" fill="#1E3A8A" opacity="0.5"/><circle cx="20" cy="200" r="55" fill="#DC2626" opacity="0.35"/><rect width="340" height="50" fill="#1E293B"/></svg>'
        ],
        [
            'name' => 'Sunset Gradient',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><defs><linearGradient id="g6" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#FFF7ED"/><stop offset="100%" stop-color="#FFEDD5"/></linearGradient></defs><rect width="340" height="215" fill="url(#g6)"/><path d="M0,0 L340,0 L340,56 L0,56 Z" fill="#C2410C"/><rect y="205" width="340" height="10" fill="#EA580C"/></svg>'
        ],
        [
            'name' => 'Teal Geometric',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#F0FDFA"/><polygon points="0,0 340,0 340,50 0,68" fill="#0F766E"/><polygon points="240,215 340,145 340,215" fill="#14B8A6" opacity="0.25"/></svg>'
        ],
        [
            'name' => 'Maroon Heritage',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FFFDF9"/><rect width="340" height="54" fill="#881337"/><rect y="54" width="340" height="5" fill="#FBBF24"/><rect y="205" width="340" height="10" fill="#881337"/></svg>'
        ],
        [
            'name' => 'Indigo Stripes',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#EEF2FF"/><rect width="340" height="55" fill="#312E81"/><rect x="0" y="55" width="12" height="160" fill="#4F46E5"/><rect y="206" width="340" height="9" fill="#312E81"/></svg>'
        ],
        [
            'name' => 'Coral Modern',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FFFFFF"/><path d="M0,0 L340,0 L340,60 Q250,40 170,60 T0,60 Z" fill="#E11D48"/><rect y="206" width="340" height="9" fill="#111827"/></svg>'
        ],
        [
            'name' => 'Slate Minimal',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#F8FAFC"/><rect width="340" height="50" fill="#334155"/><rect x="10" y="60" width="320" height="145" rx="8" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1"/></svg>'
        ],
        [
            'name' => 'Violet Prism',
            'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 215"><rect width="340" height="215" fill="#FAF5FF"/><polygon points="0,0 340,0 340,64 0,48" fill="#5B21B6"/><polygon points="0,215 110,180 340,215" fill="#7C3AED" opacity="0.2"/></svg>'
        ],
    ];

    foreach ($templates as &$t) {
        $t['image_url'] = 'data:image/svg+xml;base64,' . base64_encode($t['svg']);
    }
    return $templates;
}

function getDefaultCardLayout(): array {
    return [
        'school_name'   => ['x' => 12,  'y' => 10,  'size' => 13, 'color' => '#FFFFFF', 'visible' => true],
        'school_addr'   => ['x' => 12,  'y' => 28,  'size' => 9,  'color' => '#E5E7EB', 'visible' => true],
        'photo'         => ['x' => 14,  'y' => 68,  'size' => 78, 'color' => '#1E3A8A', 'visible' => true],
        'name'          => ['x' => 105, 'y' => 68,  'size' => 13, 'color' => '#111827', 'visible' => true],
        'father_name'   => ['x' => 105, 'y' => 86,  'size' => 10, 'color' => '#374151', 'visible' => true],
        'mother_name'   => ['x' => 105, 'y' => 101, 'size' => 10, 'color' => '#374151', 'visible' => true],
        'dob'           => ['x' => 105, 'y' => 116, 'size' => 10, 'color' => '#374151', 'visible' => true],
        'class_section' => ['x' => 105, 'y' => 131, 'size' => 10, 'color' => '#1E3A8A', 'visible' => true],
        'roll_number'   => ['x' => 210, 'y' => 131, 'size' => 10, 'color' => '#DC2626', 'visible' => true],
        'mobile'        => ['x' => 105, 'y' => 146, 'size' => 10, 'color' => '#374151', 'visible' => true],
        'blood_group'   => ['x' => 235, 'y' => 146, 'size' => 10, 'color' => '#DC2626', 'visible' => true],
        'address'       => ['x' => 14,  'y' => 164, 'size' => 9,  'color' => '#374151', 'visible' => true],
        'qr_code'       => ['x' => 282, 'y' => 148, 'size' => 44, 'color' => '#111827', 'visible' => true],
    ];
}
