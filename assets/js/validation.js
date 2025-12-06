/**
 * Form Validation JavaScript
 * MediConnect - Smart Health Assistance Portal
 */

document.addEventListener("DOMContentLoaded", () => {
  // Registration Form Validation
  var registerForm = document.getElementById("registerForm")
  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      if (!validateRegistrationForm()) {
        e.preventDefault()
      }
    })
  }

  // Appointment Form Validation
  var appointmentForm = document.getElementById("appointmentForm")
  if (appointmentForm) {
    appointmentForm.addEventListener("submit", (e) => {
      if (!validateAppointmentForm()) {
        e.preventDefault()
      }
    })
  }

  // Upload Form Validation
  var uploadForm = document.getElementById("uploadForm")
  if (uploadForm) {
    uploadForm.addEventListener("submit", (e) => {
      if (!validateUploadForm()) {
        e.preventDefault()
      }
    })
  }
})

/**
 * Validate Registration Form
 */
function validateRegistrationForm() {
  var name = document.getElementById("name").value.trim()
  var email = document.getElementById("email").value.trim()
  var phone = document.getElementById("phone").value.trim()
  var password = document.getElementById("password").value
  var confirmPassword = document.getElementById("confirm_password").value
  var terms = document.getElementById("terms").checked

  // Name validation
  if (name.length < 2) {
    showValidationError("name", "Name must be at least 2 characters")
    return false
  }

  // Email validation
  if (!isValidEmail(email)) {
    showValidationError("email", "Please enter a valid email address")
    return false
  }

  // Phone validation
  if (!isValidPhone(phone)) {
    showValidationError("phone", "Please enter a valid phone number")
    return false
  }

  // Password validation
  if (password.length < 6) {
    showValidationError("password", "Password must be at least 6 characters")
    return false
  }

  // Confirm password validation
  if (password !== confirmPassword) {
    showValidationError("confirm_password", "Passwords do not match")
    return false
  }

  // Terms validation
  if (!terms) {
    alert("Please accept the Terms of Service and Privacy Policy")
    return false
  }

  return true
}

/**
 * Validate Appointment Form
 */
function validateAppointmentForm() {
  var hospitalId = document.getElementById("hospital_id").value
  var appointmentDate = document.getElementById("appointment_date").value
  var appointmentTime = document.getElementById("appointment_time").value
  var reason = document.getElementById("reason").value.trim()

  if (!hospitalId) {
    showValidationError("hospital_id", "Please select a hospital")
    return false
  }

  if (!appointmentDate) {
    showValidationError("appointment_date", "Please select a date")
    return false
  }

  // Check if date is in the past
  var selectedDate = new Date(appointmentDate)
  var today = new Date()
  today.setHours(0, 0, 0, 0)

  if (selectedDate < today) {
    showValidationError("appointment_date", "Date cannot be in the past")
    return false
  }

  if (!appointmentTime) {
    showValidationError("appointment_time", "Please select a time")
    return false
  }

  if (reason.length < 10) {
    showValidationError("reason", "Please provide more details about your visit")
    return false
  }

  return true
}

/**
 * Validate Upload Form
 */
function validateUploadForm() {
  var reportName = document.getElementById("report_name").value.trim()
  var reportFile = document.getElementById("report_file").files[0]

  if (reportName.length < 3) {
    showValidationError("report_name", "Report name must be at least 3 characters")
    return false
  }

  if (!reportFile) {
    showValidationError("report_file", "Please select a file to upload")
    return false
  }

  // Check file type
  var allowedTypes = ["application/pdf", "image/jpeg", "image/jpg", "image/png"]
  if (!allowedTypes.includes(reportFile.type)) {
    showValidationError("report_file", "Only PDF, JPG, and PNG files are allowed")
    return false
  }

  // Check file size (5MB max)
  var maxSize = 5 * 1024 * 1024
  if (reportFile.size > maxSize) {
    showValidationError("report_file", "File size must be less than 5MB")
    return false
  }

  return true
}

/**
 * Show Validation Error
 */
function showValidationError(fieldId, message) {
  var field = document.getElementById(fieldId)
  field.classList.add("is-invalid")

  // Remove existing error message
  var existingError = field.parentNode.querySelector(".invalid-feedback")
  if (existingError) {
    existingError.remove()
  }

  // Add new error message
  var errorDiv = document.createElement("div")
  errorDiv.className = "invalid-feedback"
  errorDiv.textContent = message
  field.parentNode.appendChild(errorDiv)

  // Focus on field
  field.focus()

  // Remove error on input
  field.addEventListener(
    "input",
    () => {
      field.classList.remove("is-invalid")
    },
    { once: true },
  )
}

/**
 * Validate Email Format
 */
function isValidEmail(email) {
  var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

/**
 * Validate Phone Format
 */
function isValidPhone(phone) {
  var phoneRegex = /^[0-9]{10,15}$/
  return phoneRegex.test(phone.replace(/[^0-9]/g, ""))
}
