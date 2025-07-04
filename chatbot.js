const chatBox = document.getElementById("chat-box");
const userInput = document.getElementById("user-input");

// Handle form submit
function sendMessage() {
  const question = userInput.value.trim();
  if (!question) return;

  addMessage(question, "user");
  showTypingIndicator();

  const answer = getBotResponse(question);

  setTimeout(() => {
    removeTypingIndicator();
    typeBotMessage(answer);
  }, 1500);

  userInput.value = "";
}

// Add a message to the chat box
function addMessage(message, sender) {
  const messageDiv = document.createElement("div");
  messageDiv.classList.add(`${sender}-message`);
  messageDiv.innerHTML = message;
  chatBox.appendChild(messageDiv);
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Show typing indicator
function showTypingIndicator() {
  const typingDiv = document.createElement("div");
  typingDiv.className = "typing-indicator";
  typingDiv.id = "typing-indicator";
  typingDiv.innerHTML = `<span></span><span></span><span></span>`;
  chatBox.appendChild(typingDiv);
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Remove typing indicator
function removeTypingIndicator() {
  const typingDiv = document.getElementById("typing-indicator");
  if (typingDiv) typingDiv.remove();
}

// Simulate typing bot message
function typeBotMessage(text) {
  const messageDiv = document.createElement("div");
  messageDiv.classList.add("bot-message", "typing-text");
  chatBox.appendChild(messageDiv);
  chatBox.scrollTop = chatBox.scrollHeight;

  let i = 0;
  const isHTML = /<[^>]+>/.test(text); // Check if text contains HTML tags

  if (isHTML) {
    // Directly show HTML response without typing effect
    messageDiv.innerHTML = text;
    messageDiv.classList.remove("typing-text");
    messageDiv.style.borderRight = "none";
  } else {
    function type() {
      if (i < text.length) {
        messageDiv.textContent += text.charAt(i);
        chatBox.scrollTop = chatBox.scrollHeight;
        i++;
        setTimeout(type, 20); // Typing speed
      } else {
        messageDiv.classList.remove("typing-text");
        messageDiv.style.borderRight = "none";
      }
    }
    type();
  }
}

// Bot responses (UNCHANGED)
function getBotResponse(input) {
  input = input.toLowerCase();

  if (input.includes("hi") || input.includes("hello")) {
    return "Hello! I'm DormBot🤖. How can I help you with anything about the dormitory?";
  } else if (input.includes("can i ask") || input.includes("may i ask")) {
    return "Of course! Feel free to ask me anything about the dormitory. 😊";
  } else if (input.includes("rules")) {
    return `<strong>Dormitory Rules:</strong> <br>
      • Quiet hours after 10 PM<br>
      • No alcohol allowed<br>
      • Keep shared spaces clean<br>
      • Respect other dormers<br>
      • No overnight guests`;
  } else if (input.includes("curfew")) {
    return "The curfew is at 9:00 PM.";
  } else if (input.includes("rate") || input.includes("payment") || input.includes("cost")) {
    return "The rate is ₱700 per head. Please contact the dorm manager for payment details.";
  } else if (input.includes("wifi") || input.includes("internet")) {
    return "Yes, high-speed WiFi is available in all dorm rooms and common areas.";
  } else if (input.includes("how many") && input.includes("room") || input.includes("bed")) {
    return "There are 8 students in one room, and each room has 8 beds.";
  } else if (input.includes("check-in")) {
    return "Check-in time is between 8:00 AM and 6:00 PM. Please bring your student ID.";
  } else if (input.includes("check-out")) {
    return "Check-out must be done before the semester ends. Contact the admin for the exact dates.";
  } else if (input.includes("visitor") || input.includes("visitors")) {
    return "Visitors are allowed between 9:00 AM and 9:00 PM. They must sign in at the front desk.";
  } else if (input.includes("location") || input.includes("located")) {
    return "The dormitory is located at West Visayas State University, behind the College of Nursing building.";
  } else if (input.includes("contact") || input.includes("admin")) {
    return "You can contact the admin at ctrlroom@wvsu.edu.ph or visit the office on the 1st floor.";
  } else if (input.includes("thank you") || input.includes("thanks")) {
    return "You're welcome! 😊 Let me know if there's anything else you need.";
  } else if (input.includes("bye")) {
    return "Goodbye! Feel free to reach out anytime. 😊";
  } else {
    return "I'm not sure how to answer that yet. Try asking about rules, fees, or curfew!";
  }
}
