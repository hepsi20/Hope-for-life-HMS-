document.addEventListener('DOMContentLoaded', function() {
    // Sample data for demonstration
    const scheduleData = [
        {
            patientId: "P001",
            patientName: "John Smith",
            department: "Cardiology",
            date: "2024-03-30",
            time: "09:00 AM",
            doctor: "Dr. Smith",
            visitPurpose: "Regular Checkup",
            doctorReview: "Patient shows normal cardiac function. Follow-up in 6 months."
        },
        {
            patientId: "P002",
            patientName: "Emily Johnson",
            department: "Ophthalmology",
            date: "2024-03-30",
            time: "10:30 AM",
            doctor: "Dr. Johnson",
            visitPurpose: "Vision Test",
            doctorReview: "Minor astigmatism. Prescribed corrective lenses."
        },
        {
            patientId: "P003",
            patientName: "Michael Brown",
            department: "Dermatology",
            date: "2024-03-31",
            time: "02:00 PM",
            doctor: "Dr. Martinez",
            visitPurpose: "Skin Rash",
            doctorReview: "Diagnosed with contact dermatitis. Prescribed topical cream."
        },
        {
            patientId: "P004",
            patientName: "Sarah Wilson",
            department: "Neurology",
            date: "2024-04-01",
            time: "11:00 AM",
            doctor: "Dr. Williams",
            visitPurpose: "Headache Assessment",
            doctorReview: "Migraine diagnosis. Prescribed medication and recommended lifestyle changes."
        },
        {
            patientId: "P005",
            patientName: "David Lee",
            department: "Cardiology",
            date: "2024-04-02",
            time: "09:30 AM",
            doctor: "Dr. Smith",
            visitPurpose: "Blood Pressure Check",
            doctorReview: "Blood pressure slightly elevated. Recommended diet modifications."
        }
    ];

    // Reference to DOM elements
    const scheduleTableBody = document.getElementById('scheduleTableBody');
    const modalTableBody = document.getElementById('modalTableBody');
    const viewAllBtn = document.getElementById('viewAllBtn');
    const viewAllModal = document.getElementById('viewAllModal');
    const closeBtn = document.querySelector('.close-btn');
    const menuIcon = document.getElementById('menuicn');
    const navContainer = document.getElementById('navcontainer');
    const mainContent = document.getElementById('main');

    // Filter elements
    const departmentFilter = document.getElementById('departmentFilter');
    const doctorFilter = document.getElementById('doctorFilter');
    const dateFilter = document.getElementById('dateFilter');
    const modalDepartmentFilter = document.getElementById('modalDepartmentFilter');
    const modalDoctorFilter = document.getElementById('modalDoctorFilter');

    // Initialize the main table (without Doctor's Review)
    function populateMainTable(data) {
        scheduleTableBody.innerHTML = '';
        
        data.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.patientId}</td>
                <td>${item.patientName}</td>
                <td>${item.department}</td>
                <td>${formatDate(item.date)}</td>
                <td>${item.time}</td>
                <td>${item.doctor}</td>
                <td>${item.visitPurpose}</td>
            `;
            scheduleTableBody.appendChild(row);
        });
    }

    // Initialize the modal table (with Doctor's Review)
    function populateModalTable(data) {
        modalTableBody.innerHTML = '';
        
        data.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.patientId}</td>
                <td>${item.patientName}</td>
                <td>${item.department}</td>
                <td>${formatDate(item.date)}</td>
                <td>${item.time}</td>
                <td>${item.doctor}</td>
                <td>${item.visitPurpose}</td>
                <td class="doctor-review">${item.doctorReview}</td>
            `;
            modalTableBody.appendChild(row);
        });
    }

    // Format date for better display
    function formatDate(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString(undefined, options);
    }

    // Filter function for main table
    function filterMainTable() {
        const department = departmentFilter.value;
        const doctor = doctorFilter.value;
        const date = dateFilter.value;
        
        let filteredData = scheduleData.filter(item => {
            // Department filter
            if (department !== 'all' && item.department !== department) {
                return false;
            }
            
            // Doctor filter
            if (doctor !== 'all' && item.doctor !== doctor) {
                return false;
            }
            
            // Date filter
            if (date !== 'all') {
                const currentDate = new Date();
                currentDate.setHours(0, 0, 0, 0);
                const itemDate = new Date(item.date);
                
                if (date === '2024-03-30' && itemDate.toDateString() !== currentDate.toDateString()) {
                    return false;
                } else if (date === 'upcoming' && itemDate <= currentDate) {
                    return false;
                } else if (date === 'past' && itemDate >= currentDate) {
                    return false;
                }
            }
            
            return true;
        });
        
        populateMainTable(filteredData);
    }

    // Filter function for modal table
    function filterModalTable() {
        const department = modalDepartmentFilter.value;
        const doctor = modalDoctorFilter.value;
        
        let filteredData = scheduleData.filter(item => {
            // Department filter
            if (department !== 'all' && item.department !== department) {
                return false;
            }
            
            // Doctor filter
            if (doctor !== 'all' && item.doctor !== doctor) {
                return false;
            }
            
            return true;
        });
        
        populateModalTable(filteredData);
    }

    // Event listeners for filters
    departmentFilter.addEventListener('change', filterMainTable);
    doctorFilter.addEventListener('change', filterMainTable);
    dateFilter.addEventListener('change', filterMainTable);
    modalDepartmentFilter.addEventListener('change', filterModalTable);
    modalDoctorFilter.addEventListener('change', filterModalTable);

    // Modal functions
    viewAllBtn.addEventListener('click', function() {
        viewAllModal.style.display = 'block';
        populateModalTable(scheduleData);
    });
    
    closeBtn.addEventListener('click', function() {
        viewAllModal.style.display = 'none';
    });
    
    window.addEventListener('click', function(event) {
        if (event.target === viewAllModal) {
            viewAllModal.style.display = 'none';
        }
    });

    // Mobile menu toggle
    if (menuIcon) {
        menuIcon.addEventListener('click', function() {
            // Toggle the navigation sidebar
            navContainer.classList.toggle('navclose');
            
            // Toggle the main content width
            mainContent.classList.toggle('main-expanded');
        });
    }

    // Initialize tables on page load
    populateMainTable(scheduleData);
    
    // Set today's date in the date filter
    const today = new Date();
    const formattedDate = today.toISOString().split('T')[0];
    const todayOption = dateFilter.querySelector(`option[value="2024-03-30"]`);
    if (todayOption) {
        todayOption.textContent = `Today (${today.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })})`;
    }
});