    </div> <!-- Close admin-layout -->
    
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Ensure all form elements are fully interactive
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, textarea, select');
            inputs.forEach((input, index) => {
                input.style.cursor = 'text';
                input.setAttribute('tabindex', '0');
                
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#E91E63';
                    this.style.boxShadow = '0 0 0 3px rgba(233, 30, 99, 0.2)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.borderColor = '#ddd';
                    this.style.boxShadow = 'none';
                });
            });
            
            const buttons = document.querySelectorAll('button');
            buttons.forEach(button => {
                button.style.cursor = 'pointer';
            });
        });
    </script>
</body>
</html>