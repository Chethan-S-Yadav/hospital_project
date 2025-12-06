/**
 * Symptom Checker JavaScript
 * MediConnect - Smart Health Assistance Portal
 */

// Symptom Database with guidance
const symptomDatabase = {
  headache: {
    name: "Headache",
    guidance:
      "Rest in a quiet, dark room. Stay hydrated and consider over-the-counter pain relievers. If headaches are severe, frequent, or accompanied by other symptoms, consult a doctor.",
    severity: "low",
  },
  dizziness: {
    name: "Dizziness",
    guidance:
      "Sit or lie down immediately. Avoid sudden movements. Stay hydrated. If dizziness persists or is accompanied by other symptoms, seek medical attention.",
    severity: "medium",
  },
  fatigue: {
    name: "Fatigue",
    guidance:
      "Ensure adequate sleep (7-9 hours). Stay hydrated and maintain a balanced diet. If fatigue persists for more than 2 weeks, consult a healthcare provider.",
    severity: "low",
  },
  cough: {
    name: "Cough",
    guidance:
      "Stay hydrated with warm fluids. Use honey for soothing (if over 1 year old). Consider over-the-counter cough medicine. If cough persists over 2 weeks or produces blood, see a doctor.",
    severity: "low",
  },
  sore_throat: {
    name: "Sore Throat",
    guidance:
      "Gargle with warm salt water. Stay hydrated. Use throat lozenges. If accompanied by high fever or difficulty swallowing, seek medical attention.",
    severity: "low",
  },
  runny_nose: {
    name: "Runny/Stuffy Nose",
    guidance:
      "Use saline nasal spray. Stay hydrated. Use a humidifier. Over-the-counter decongestants may help. Usually resolves within 7-10 days.",
    severity: "low",
  },
  breathing_difficulty: {
    name: "Difficulty Breathing",
    guidance:
      "This can be serious. Sit upright and try to stay calm. If breathing difficulty is severe or sudden, seek emergency medical care immediately.",
    severity: "high",
  },
  fever: {
    name: "Fever",
    guidance:
      "Rest and stay hydrated. Use over-the-counter fever reducers as directed. If fever exceeds 103°F (39.4°C) or lasts more than 3 days, consult a doctor.",
    severity: "medium",
  },
  chills: {
    name: "Chills",
    guidance:
      "Keep warm with blankets. Stay hydrated. Chills often accompany fever - monitor your temperature. If persistent, seek medical advice.",
    severity: "low",
  },
  body_aches: {
    name: "Body Aches",
    guidance:
      "Rest and stay hydrated. Over-the-counter pain relievers may help. Gentle stretching and warm baths can provide relief. If severe or persistent, consult a doctor.",
    severity: "low",
  },
  stomach_pain: {
    name: "Stomach Pain",
    guidance:
      "Avoid solid foods temporarily. Stay hydrated with clear fluids. Avoid spicy, fatty, or acidic foods. If pain is severe, persistent, or accompanied by vomiting blood, seek immediate care.",
    severity: "medium",
  },
  nausea: {
    name: "Nausea/Vomiting",
    guidance:
      "Rest and avoid solid foods. Sip clear fluids slowly. Ginger tea may help. If vomiting persists over 24 hours or contains blood, seek medical attention.",
    severity: "medium",
  },
  diarrhea: {
    name: "Diarrhea",
    guidance:
      "Stay well hydrated with water and electrolyte solutions. Avoid dairy, fatty, and high-fiber foods. If diarrhea lasts more than 2 days or contains blood, see a doctor.",
    severity: "medium",
  },
  loss_appetite: {
    name: "Loss of Appetite",
    guidance:
      "Eat small, frequent meals. Choose nutrient-dense foods. Stay hydrated. If loss of appetite persists for more than 2 weeks, consult a healthcare provider.",
    severity: "low",
  },
  rash: {
    name: "Skin Rash",
    guidance:
      "Avoid scratching. Keep the area clean and dry. Use over-the-counter anti-itch cream. If rash spreads rapidly, is painful, or accompanied by fever, seek medical attention.",
    severity: "medium",
  },
  chest_pain: {
    name: "Chest Pain",
    guidance:
      "Chest pain can be serious. If pain is severe, crushing, or accompanied by shortness of breath, sweating, or pain radiating to arm/jaw, call emergency services immediately.",
    severity: "high",
  },
}

// Condition patterns
const conditionPatterns = [
  {
    name: "Common Cold",
    symptoms: ["cough", "sore_throat", "runny_nose", "fatigue"],
    minMatch: 2,
    guidance:
      "You may have a common cold. Rest, stay hydrated, and symptoms usually resolve within 7-10 days. Over-the-counter medications can help manage symptoms.",
  },
  {
    name: "Flu (Influenza)",
    symptoms: ["fever", "body_aches", "fatigue", "cough", "chills", "headache"],
    minMatch: 3,
    guidance:
      "You may have the flu. Rest, stay hydrated, and consider antiviral medications if within 48 hours of symptom onset. Consult a doctor if symptoms are severe.",
  },
  {
    name: "Gastroenteritis",
    symptoms: ["stomach_pain", "nausea", "diarrhea", "fever", "loss_appetite"],
    minMatch: 2,
    guidance:
      "You may have gastroenteritis (stomach flu). Stay hydrated, rest, and avoid solid foods until symptoms improve. Seek medical care if symptoms persist over 2 days.",
  },
  {
    name: "Migraine",
    symptoms: ["headache", "nausea", "dizziness", "fatigue"],
    minMatch: 2,
    guidance:
      "You may be experiencing a migraine. Rest in a dark, quiet room. Over-the-counter pain relievers may help. If migraines are frequent, consult a doctor.",
  },
]

// Check symptoms button click handler
document.getElementById("checkSymptoms").addEventListener("click", () => {
  var selectedSymptoms = []
  var checkboxes = document.querySelectorAll(".symptom-check:checked")

  checkboxes.forEach((checkbox) => {
    selectedSymptoms.push(checkbox.value)
  })

  if (selectedSymptoms.length === 0) {
    showResults(
      '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Please select at least one symptom to check.</div>',
    )
    return
  }

  var results = analyzeSymptoms(selectedSymptoms)
  showResults(results)
})

/**
 * Analyze selected symptoms
 */
function analyzeSymptoms(symptoms) {
  var html = ""
  var highSeverity = false

  // Check for high severity symptoms
  symptoms.forEach((symptom) => {
    if (symptomDatabase[symptom] && symptomDatabase[symptom].severity === "high") {
      highSeverity = true
    }
  })

  // High severity warning
  if (highSeverity) {
    html += `
            <div class="alert alert-danger mb-4">
                <h5 class="alert-heading"><i class="bi bi-exclamation-octagon me-2"></i>Important Warning</h5>
                <p class="mb-0">Some of your symptoms may require immediate medical attention. Please consider seeking emergency care or consulting a healthcare provider immediately.</p>
            </div>
        `
  }

  // Check for condition patterns
  var matchedConditions = []
  conditionPatterns.forEach((condition) => {
    var matchCount = 0
    condition.symptoms.forEach((symptom) => {
      if (symptoms.includes(symptom)) {
        matchCount++
      }
    })

    if (matchCount >= condition.minMatch) {
      matchedConditions.push({
        name: condition.name,
        guidance: condition.guidance,
        matchCount: matchCount,
        totalSymptoms: condition.symptoms.length,
      })
    }
  })

  // Show possible conditions
  if (matchedConditions.length > 0) {
    html += '<h5 class="mb-3"><i class="bi bi-clipboard-data me-2"></i>Possible Conditions</h5>'
    matchedConditions.forEach((condition) => {
      html += `
                <div class="card mb-3 border-primary">
                    <div class="card-body">
                        <h6 class="card-title text-primary">${condition.name}</h6>
                        <p class="card-text">${condition.guidance}</p>
                        <small class="text-muted">Matching ${condition.matchCount} of ${condition.totalSymptoms} common symptoms</small>
                    </div>
                </div>
            `
    })
  }

  // Individual symptom guidance
  html += '<h5 class="mb-3 mt-4"><i class="bi bi-list-check me-2"></i>Symptom-Specific Guidance</h5>'
  symptoms.forEach((symptom) => {
    if (symptomDatabase[symptom]) {
      var data = symptomDatabase[symptom]
      var severityClass = data.severity === "high" ? "danger" : data.severity === "medium" ? "warning" : "info"
      var severityText = data.severity === "high" ? "Seek Care" : data.severity === "medium" ? "Monitor" : "Self-Care"

      html += `
                <div class="card mb-2">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>${data.name}</strong>
                                <p class="mb-0 small text-muted">${data.guidance}</p>
                            </div>
                            <span class="badge bg-${severityClass}">${severityText}</span>
                        </div>
                    </div>
                </div>
            `
    }
  })

  // General recommendations
  html += `
        <div class="alert alert-info mt-4">
            <h6 class="alert-heading"><i class="bi bi-lightbulb me-2"></i>General Recommendations</h6>
            <ul class="mb-0">
                <li>Stay hydrated by drinking plenty of water</li>
                <li>Get adequate rest and sleep</li>
                <li>Monitor your symptoms and note any changes</li>
                <li>If symptoms worsen or persist, consult a healthcare provider</li>
            </ul>
        </div>
    `

  return html
}

/**
 * Show results in the container
 */
function showResults(html) {
  var container = document.getElementById("resultsContainer")
  container.innerHTML = html
  container.scrollIntoView({ behavior: "smooth", block: "start" })
}
