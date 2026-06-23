// Form Validation Functions

// Validate Email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Validate Phone Number (Pakistan format)
function isValidPhone(phone) {
    const phoneRegex = /^(\+92|0)?[0-9]{10,}$/;
    return phoneRegex.test(phone.replace(/[-\s]/g, ''));
}

// Validate Roll Number
function isValidRollNumber(rollNumber) {
    // Example: CS-001, SE-002
    const rollRegex = /^[A-Z]{2,3}-\d{3,}$/;
    return rollRegex.test(rollNumber);
}

// Validate GPA (0-4.0)
function isValidGPA(gpa) {
    const gpaNum = parseFloat(gpa);
    return !isNaN(gpaNum) && gpaNum >= 0 && gpaNum <= 4.0;
}

// Validate Student Form
function validateStudentForm(formId) {
    const form = document.getElementById(formId);
    
    if (!form) {
        console.error("Form not found with ID: " + formId);
        return false;
    }

    // Clear previous error messages
    document.querySelectorAll('.error-message').forEach(el => el.remove());
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    let isValid = true;
    const fields = form.querySelectorAll('input[required], select[required]');

    fields.forEach(field => {
        const value = field.value.trim();
        
        // Check if field is empty
        if (!value) {
            showFieldError(field, 'This field is required');
            isValid = false;
            return;
        }

        // Specific validations
        if (field.name === 'roll_number' && !isValidRollNumber(value)) {
            showFieldError(field, 'Invalid Roll Number format (e.g., CS-001)');
            isValid = false;
        }

        if (field.name === 'email' && !isValidEmail(value)) {
            showFieldError(field, 'Invalid email address');
            isValid = false;
        }

        if (field.name === 'phone' && value && !isValidPhone(value)) {
            showFieldError(field, 'Invalid phone number');
            isValid = false;
        }

        if (field.name === 'gpa' && value && !isValidGPA(value)) {
            showFieldError(field, 'GPA must be between 0 and 4.0');
            isValid = false;
        }

        if (field.name === 'date_of_birth') {
            const age = calculateAge(value);
            if (age < 16) {
                showFieldError(field, 'Student must be at least 16 years old');
                isValid = false;
            }
        }
    });

    return isValid;
}

// Show field error
function showFieldError(field, message) {
    field.classList.add('is-invalid');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message text-danger';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

// Calculate age from birthdate
function calculateAge(birthDate) {
    const today = new Date();
    const birth = new Date(birthDate);
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    
    return age;
}

// Search functionality
function searchStudents() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    const filter = searchInput.value.toLowerCase();
    const table = document.querySelector('table tbody');
    
    if (!table) return;

    const rows = table.querySelectorAll('tr');
    let visibleCount = 0;

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // Show message if no results found
    const emptyMessage = document.getElementById('noResults');
    if (visibleCount === 0) {
        if (!emptyMessage) {
            const message = document.createElement('tr');
            message.id = 'noResults';
            message.innerHTML = '<td colspan="100%" class="text-center text-muted py-4">No students found</td>';
            table.appendChild(message);
        }
    } else if (emptyMessage) {
        emptyMessage.remove();
    }
}

// Delete confirmation
function confirmDelete(studentId) {
    if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
        window.location.href = 'delete_student.php?id=' + studentId;
    }
}

// Format date to YYYY-MM-DD
function formatDate(dateString) {
    const date = new Date(dateString);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

// Export table to CSV
function exportToCSV() {
    const table = document.querySelector('table');
    if (!table) {
        alert('No table found');
        return;
    }

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        
        cols.forEach((col, index) => {
            // Skip action column
            if (index < cols.length - 1) {
                csvRow.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
            }
        });
        
        csv.push(csvRow.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const link = document.createElement('a');
    link.href = window.URL.createObjectURL(blob);
    link.download = 'students_' + new Date().toISOString().slice(0, 10) + '.csv';
    link.click();
}

// Print functionality
function printStudents() {
    window.print();
}

// Real-time search as user types
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', searchStudents);
    }

    // Form submission validation
    const forms = document.querySelectorAll('form[data-validate="true"]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateStudentForm(form.id)) {
                e.preventDefault();
            }
        });
    });
});
