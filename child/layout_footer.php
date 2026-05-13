            </div> <!-- Close fade-in -->
        </main>
    </div> <!-- Close child-wrapper -->

    <script>
        // Mobile sidebar toggle
        if (window.innerWidth <= 768) {
            let sidebarToggle = document.createElement('button');
            sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
            sidebarToggle.style.position = 'fixed';
            sidebarToggle.style.bottom = '20px';
            sidebarToggle.style.right = '20px';
            sidebarToggle.style.zIndex = '1001';
            sidebarToggle.style.background = '#667eea';
            sidebarToggle.style.color = 'white';
            sidebarToggle.style.border = 'none';
            sidebarToggle.style.width = '50px';
            sidebarToggle.style.height = '50px';
            sidebarToggle.style.borderRadius = '50%';
            sidebarToggle.style.cursor = 'pointer';
            sidebarToggle.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
            document.body.appendChild(sidebarToggle);

            sidebarToggle.onclick = function() {
                document.querySelector('.child-sidebar').classList.toggle('active');
            };
        }
    </script>
</body>
</html>