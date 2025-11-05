<?php
require_once __DIR__ . '/../config/database.php';

// Array de cursos de ejemplo
$courses = array(
    array(
        'title' => 'Introducción a la Ciberseguridad',
        'description' => 'Aprende los fundamentos de la seguridad informática y las principales amenazas en el mundo digital.',
        'youtube_url' => 'https://www.youtube.com/watch?v=Kx4y9c7w2JQ',
        'thumbnail_url' => 'https://img.youtube.com/vi/Kx4y9c7w2JQ/maxresdefault.jpg'
    ),
    array(
        'title' => 'Hacking Ético',
        'description' => 'Descubre las técnicas y herramientas utilizadas en el hacking ético para proteger sistemas informáticos.',
        'youtube_url' => 'https://www.youtube.com/watch?v=sH4JCwjybGs',
        'thumbnail_url' => 'https://img.youtube.com/vi/sH4JCwjybGs/maxresdefault.jpg'
    ),
    array(
        'title' => 'Seguridad en Redes',
        'description' => 'Aprende a proteger redes empresariales y personales contra ataques cibernéticos.',
        'youtube_url' => 'https://www.youtube.com/watch?v=eB0Xt_Sieqk',
        'thumbnail_url' => 'https://img.youtube.com/vi/eB0Xt_Sieqk/maxresdefault.jpg'
    ),
    array(
        'title' => 'Análisis de Malware',
        'description' => 'Estudia cómo identificar y analizar diferentes tipos de malware y su impacto en los sistemas.',
        'youtube_url' => 'https://www.youtube.com/watch?v=DF8Gh7EGqZw',
        'thumbnail_url' => 'https://img.youtube.com/vi/DF8Gh7EGqZw/maxresdefault.jpg'
    ),
    array(
        'title' => 'Seguridad en Aplicaciones Web',
        'description' => 'Descubre las vulnerabilidades más comunes en aplicaciones web y cómo prevenirlas.',
        'youtube_url' => 'https://www.youtube.com/watch?v=C7_YZ_vvixE',
        'thumbnail_url' => 'https://img.youtube.com/vi/C7_YZ_vvixE/maxresdefault.jpg'
    ),
    array(
        'title' => 'Criptografía Básica',
        'description' => 'Introducción a los conceptos fundamentales de la criptografía y su aplicación en la seguridad.',
        'youtube_url' => 'https://www.youtube.com/watch?v=xvNm1JfQnHg',
        'thumbnail_url' => 'https://img.youtube.com/vi/xvNm1JfQnHg/maxresdefault.jpg'
    )
);

// Preparar la consulta SQL
$stmt = mysqli_prepare($conn, "INSERT INTO courses (title, description, youtube_url, thumbnail_url) VALUES (?, ?, ?, ?)");

// Insertar cada curso
foreach ($courses as $course) {
    mysqli_stmt_bind_param($stmt, "ssss", 
        $course['title'],
        $course['description'],
        $course['youtube_url'],
        $course['thumbnail_url']
    );
    mysqli_stmt_execute($stmt);
}

mysqli_stmt_close($stmt);
echo "Cursos agregados exitosamente!";
?>