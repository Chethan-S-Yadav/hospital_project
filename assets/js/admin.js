/**
 * Admin Panel JavaScript
 * MediConnect - Smart Health Assistance Portal
 */

document.addEventListener("DOMContentLoaded", () => {
  // Sidebar toggle for mobile
  var sidebarToggle = document.getElementById("sidebarToggle")
  var sidebar = document.querySelector(".admin-sidebar")

  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener("click", () => {
      sidebar.classList.toggle("show")
    })

    // Close sidebar when clicking outside
    document.addEventListener("click", (e) => {
      if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
        sidebar.classList.remove("show")
      }
    })
  }

  // Auto-hide alerts
  var alerts = document.querySelectorAll(".alert-dismissible")
  var bootstrap = window.bootstrap // Declare the bootstrap variable
  alerts.forEach((alert) => {
    setTimeout(() => {
      var bsAlert = new bootstrap.Alert(alert)
      bsAlert.close()
    }, 5000)
  })
})

/**
 * Confirm Delete Action
 */
function confirmDelete(message) {
  return confirm(message || "Are you sure you want to delete this item? This action cannot be undone.")
}

/**
 * Format Date
 */
function formatDate(dateString) {
  var options = { year: "numeric", month: "short", day: "numeric" }
  return new Date(dateString).toLocaleDateString("en-US", options)
}

/**
 * Format Time
 */
function formatTime(timeString) {
  return new Date("1970-01-01T" + timeString).toLocaleTimeString("en-US", {
    hour: "numeric",
    minute: "2-digit",
    hour12: true,
  })
}
