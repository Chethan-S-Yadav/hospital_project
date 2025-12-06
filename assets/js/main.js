/**
 * Main JavaScript File
 * MediConnect - Smart Health Assistance Portal
 */

// Import Bootstrap
var bootstrap = window.bootstrap

// Document Ready
document.addEventListener("DOMContentLoaded", () => {
  // Initialize tooltips
  initTooltips()

  // Initialize form validation
  initFormValidation()

  // Auto-hide alerts
  autoHideAlerts()
})

/**
 * Initialize Bootstrap Tooltips
 */
function initTooltips() {
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))
}

/**
 * Initialize Form Validation
 */
function initFormValidation() {
  var forms = document.querySelectorAll(".needs-validation")
  Array.prototype.slice.call(forms).forEach((form) => {
    form.addEventListener(
      "submit",
      (event) => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add("was-validated")
      },
      false,
    )
  })
}

/**
 * Auto-hide Alerts after 5 seconds
 */
function autoHideAlerts() {
  var alerts = document.querySelectorAll(".alert-dismissible")
  alerts.forEach((alert) => {
    setTimeout(() => {
      var bsAlert = new bootstrap.Alert(alert)
      bsAlert.close()
    }, 5000)
  })
}

/**
 * Toggle Password Visibility
 */
function togglePassword(inputId) {
  var input = document.getElementById(inputId)
  var icon = input.nextElementSibling.querySelector("i")

  if (input.type === "password") {
    input.type = "text"
    icon.classList.remove("bi-eye")
    icon.classList.add("bi-eye-slash")
  } else {
    input.type = "password"
    icon.classList.remove("bi-eye-slash")
    icon.classList.add("bi-eye")
  }
}

/**
 * Confirm Delete Action
 */
function confirmDelete(message) {
  return confirm(message || "Are you sure you want to delete this item?")
}

/**
 * Format File Size
 */
function formatFileSize(bytes) {
  if (bytes === 0) return "0 Bytes"
  var k = 1024
  var sizes = ["Bytes", "KB", "MB", "GB"]
  var i = Math.floor(Math.log(bytes) / Math.log(k))
  return Number.parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i]
}

/**
 * Show Loading Spinner
 */
function showLoading() {
  var overlay = document.createElement("div")
  overlay.className = "spinner-overlay"
  overlay.id = "loadingOverlay"
  overlay.innerHTML =
    '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
  document.body.appendChild(overlay)
}

/**
 * Hide Loading Spinner
 */
function hideLoading() {
  var overlay = document.getElementById("loadingOverlay")
  if (overlay) {
    overlay.remove()
  }
}

/**
 * Show Toast Notification
 */
function showToast(message, type = "info") {
  var toastContainer = document.getElementById("toastContainer")
  if (!toastContainer) {
    toastContainer = document.createElement("div")
    toastContainer.id = "toastContainer"
    toastContainer.className = "toast-container position-fixed bottom-0 end-0 p-3"
    document.body.appendChild(toastContainer)
  }

  var toastId = "toast_" + Date.now()
  var bgClass = type === "success" ? "bg-success" : type === "error" ? "bg-danger" : "bg-info"

  var toastHtml = `
        <div id="${toastId}" class="toast ${bgClass} text-white" role="alert">
            <div class="toast-body d-flex justify-content-between align-items-center">
                ${message}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `

  toastContainer.insertAdjacentHTML("beforeend", toastHtml)
  var toast = new bootstrap.Toast(document.getElementById(toastId))
  toast.show()
}
