document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('form-voluntario');
    if (form) {
        form.addEventListener('submit', function(e) {
            var email = form.email.value;
            // Validação simples do campo email
            if (!email.includes('@') || !email.includes('.')) {
                alert('Digite um email válido.');
                e.preventDefault(); // impede o envio do formulário se inválido
            }
        });
    }
});
