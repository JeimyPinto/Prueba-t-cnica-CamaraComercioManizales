// filepath: /sistema-agendamiento-citas/sistema-agendamiento-citas/assets/js/script.js

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('agendarCitaForm');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            const nombre = document.getElementById('nombre').value;
            const documentoIdentidad = document.getElementById('documentoIdentidad').value;
            const cargo = document.getElementById('cargo').value;
            const numeroContacto = document.getElementById('numeroContacto').value;
            const nombreEmpresa = document.getElementById('nombreEmpresa').value;
            const nit = document.getElementById('nit').value;

            if (!nombre || !documentoIdentidad || !cargo || !numeroContacto || !nombreEmpresa || !nit) {
                event.preventDefault();
                alert('Por favor, complete todos los campos.');
            }
        });
    }

    const downloadLink = document.getElementById('downloadExcel');
    if (downloadLink) {
        downloadLink.addEventListener('click', function() {
            alert('Descargando la base de datos en Excel...');
        });
    }
});