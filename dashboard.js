document.addEventListener('DOMContentLoaded', () => {
    // Menu Icon Toggle
    const menuIcon = document.getElementById('menuicn');
    const navContainer = document.querySelector('.navcontainer');
    const mainContainer = document.querySelector('.main-container');

    menuIcon.addEventListener('click', () => {
        // Toggle navigation visibility
        navContainer.classList.toggle('navclose');
        
        // Adjust main container layout when nav is closed
        mainContainer.style.transition = 'all 0.5s ease-in-out';
    });

    // View All Button Functionality
    const viewAllButton = document.querySelector('.view');
    
    viewAllButton.addEventListener('click', () => {
        // Example: Open a full patients list modal or navigate to patients page
        alert('Redirecting to full patients list');
        // In a real application, you might:
        // window.location.href = 'patients-list.html';
        // Or open a modal with full patient details
    });

    // Optional: Responsive menu close on small screens
    function handleResponsiveMenu() {
        if (window.innerWidth <= 850) {
            const navLinks = document.querySelectorAll('.nav-option');
            
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    // Close navigation on link click in mobile view
                    navContainer.classList.add('navclose');
                });
            });
        }
    }

    // Call responsive menu handler
    handleResponsiveMenu();

    // Recheck responsive behavior on window resize
    window.addEventListener('resize', handleResponsiveMenu);
});
addNewAppointment({
    patientId: 'P003',
    patientName: 'Alice Johnson',
    date: '2024-04-01',
    time: '11:15 AM',
    doctor: 'Dr. Williams',
    visitPurpose: 'Annual Checkup'
});
