// Función para cargar los cursos
function loadCourses() {
    fetch('includes/get_courses.php')
        .then(response => response.json())
        .then(courses => {
            const container = document.getElementById('courses-container');
            container.innerHTML = '';
            
            courses.forEach(course => {
                const courseCard = `
                    <div class="col-md-4 mb-4">
                        <div class="card course-card">
                            <img src="${course.thumbnail_url}" class="card-img-top course-thumbnail" alt="${course.title}">
                            <div class="card-body">
                                <h5 class="card-title">${course.title}</h5>
                                <p class="card-text">${course.description}</p>
                                <a href="${course.youtube_url}" class="btn btn-primary" target="_blank">Ver Curso</a>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += courseCard;
            });
        })
        .catch(error => console.error('Error:', error));
}

// Cargar los cursos cuando se cargue la página
document.addEventListener('DOMContentLoaded', loadCourses);