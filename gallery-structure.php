<?php
function getGalleryStructure($basePath) {
    $structure = [];
    $categories = array_filter(glob($basePath . '/*'), 'is_dir');
    
    foreach ($categories as $categoryPath) {
        $categoryName = basename($categoryPath);
        $images = [];
        
        $files = glob($categoryPath . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
        foreach ($files as $file) {
            $images[] = [
                'filename' => basename($file),
                'path' => 'galleryData/' . $categoryName . '/' . basename($file)
            ];
        }
        
        $structure[$categoryName] = [
            'name' => ucfirst(str_replace('_', ' ', $categoryName)),
            'description' => getCategoryDescription($categoryName),
            'images' => $images
        ];
    }
    
    return $structure;
}

function getCategoryDescription($category) {
    $descriptions = [
        'praktikum' => 'Kegiatan praktikum laboratorium untuk berbagai mata pelajaran',
        'table_manner' => 'Pelatihan etiket makan dan tata krama di meja makan',
        'olahraga' => 'Kegiatan olahraga dan pertandingan antar kelas',
        'seni_budaya' => 'Kegiatan kesenian dan pelestarian budaya',
        'study_tour' => 'Kunjungan edukatif ke berbagai tempat bersejarah dan edukatif'
    ];
    
    return $descriptions[$category] ?? 'Dokumentasi kegiatan ' . $category;
}

$structure = getGalleryStructure('galleryData');
file_put_contents('gallery-structure.json', json_encode($structure, JSON_PRETTY_PRINT));
echo "JSON file generated!";
?>