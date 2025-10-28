<?php
require_once 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Company Attendance Tracker</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="logo.css">


  <style>
    /* === Chatbot Floating Button === */
    #chatbotIcon {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #007bff;
      color: white;
      border-radius: 50%;
      width: 75px;
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: transform 0.2s ease;
      z-index: 9999;
    }
    #chatbotIcon:hover { transform: scale(1.1); }

    /* === About Us Button === */
    #aboutUsBtn {
      position: fixed;
      bottom: 110px; /* above chatbot */
      right: 25px;
      width: 75px;
      height: 75px;
      border-radius: 50%;
      background: #28a745;
      color: white;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      z-index: 9999;
      border: none;
    }
    #aboutUsBtn:hover { background: #218838; }

    /* === Report Button === */
    #reportBtn {
      position: fixed;
      bottom: 195px; /* above About Us button */
      right: 25px;
      width: 75px;
      height: 75px;
      border-radius: 50%;
      background: #ffc107;
      color: black;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      z-index: 9999;
      border: none;
    }
    #reportBtn:hover { background: #e0a800; }

    /* === Chatbot Container === */
    #chatbotContainer {
      position: fixed;
      bottom: 115px;
      right: 25px;
      width: 340px;
      height: 460px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      z-index: 9999;
    }

    .hidden { display: none !important; }

    /* Header */
    #chatbotHeader {
      background: #007bff;
      color: white;
      padding: 14px;
      text-align: center;
      font-weight: bold;
      position: relative;
      font-size: 16px;
    }
    #chatbotHeader span#closeChat {
      position: absolute;
      right: 10px;
      top: 10px;
      cursor: pointer;
      font-size: 18px;
    }

    /* Messages */
    #chatbotMessages {
      flex: 1;
      padding: 12px;
      background: #f9f9f9;
      overflow-y: auto;
      font-size: 14px;
      display: flex;
      flex-direction: column;
    }
    .chat-user {
      align-self: flex-end;
      background: #007bff;
      color: white;
      padding: 8px 12px;
      border-radius: 12px 12px 0 12px;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }
    .chat-bot {
      align-self: flex-start;
      background: #e0e0e0;
      color: #333;
      padding: 8px 12px;
      border-radius: 12px 12px 12px 0;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }

    /* Input area */
    #chatbotInputArea {
      display: flex;
      flex-direction: column;
      border-top: 1px solid #ddd;
      padding: 10px;
      background: #fff;
    }
    #chatbotInput {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      margin-bottom: 8px;
      font-size: 14px;
    }
    #chatbotSend {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    #chatbotSend:hover { background: #0056b3; }

    /* === About Us Modal === */
    #aboutUsModal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 20000;
    }
    #aboutUsModal.show { display: flex; }

    #aboutUsContent {
      background: #fff;
      padding: 25px 40px;
      border-radius: 15px;
      text-align: center;
    }
    #aboutUsContent h3 { margin-bottom: 10px; color: #00bfff; }
    #aboutUsContent p { margin: 5px 0; color: #000; font-weight: bold; font-size: 16px; }
    #aboutUsContent button { margin-top: 15px; padding: 8px 15px; border: none; background: #007bff; color: white; border-radius: 8px; cursor: pointer; }
    #aboutUsContent button:hover { background: #0056b3; }

    /* === Report Modal === */
    #reportModal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 20000;
    }
    #reportModal.show { display: flex; }

    #reportContent {
      background: #fff;
      padding: 25px 40px;
      border-radius: 15px;
      text-align: center;
    }
    #reportContent h3 { margin-bottom: 10px; color: #00bfff; }
    #reportContent textarea {
      width: 100%;
      height: 100px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 10px;
      resize: none;
    }
    #reportContent button { padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; }
    #submitReport { background: #28a745; color: white; }
    #submitReport:hover { background: #218838; }
    #closeReport { background: #007bff; color: white; margin-left: 10px; }
    #closeReport:hover { background: #0056b3; }








    /* ===== About Us Modal Styles ===== */

/* Modal Background */
#aboutUsModal {
  display: none; /* Hidden by default */
  position: fixed;
  z-index: 999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow-y: auto;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(6px);
  animation: fadeIn 0.4s ease;
}

/* Modal Container */
.modal-content {
  background: #fff;
  color: #333;
  border-radius: 16px;
  margin: 5% auto;
  padding: 30px;
  width: 80%;
  max-width: 800px;
  box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
  text-align: center;
  animation: slideDown 0.5s ease;
}

/* Header Styles */
.modal-content h2 {
  font-size: 2rem;
  color: #0078ff;
  margin-bottom: 5px;
}

.subtitle {
  color: #555;
  font-style: italic;
  margin-bottom: 25px;
}

/* Team Grid Layout */
.team-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 15px;
  justify-items: center;
}

.member {
  background: #f3f7ff;
  border-radius: 12px;
  padding: 12px 10px;
  width: 100%;
  font-weight: 600;
  color: #333;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
  transition: all 0.25s ease;
  cursor: default;
}

/* Hover Animation */
.member:hover {
  background: #0078ff;
  color: #fff;
  transform: scale(1.05);
  box-shadow: 0 5px 15px rgba(0, 120, 255, 0.3);
}

/* Close Button */
.close-btn {
  margin-top: 30px;
  background: #0078ff;
  color: #fff;
  border: none;
  padding: 10px 25px;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.25s ease;
}

.close-btn:hover {
  background: #005fcc;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideDown {
  from { transform: translateY(-30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}






/* === FIX: Make attendance dropdown text visible === */
#attendanceUser {
  color: #000 !important;
  background-color: #fff !important;
  border: 1px solid #00e0ff !important;
  font-weight: 500;
}
#attendanceUser option {
  color: #000 !important;
  background-color: #fff !important;
}




#attendanceUser {
  color: #00e0ff !important;
  background-color: #112240 !important;
  border: 1px solid #00e0ff !important;
}
#attendanceUser option {
  color: #00e0ff !important;
  background-color: #0a192f !important;
}


  </style>
</head>

<body>
<!-- ✅ FIXED LOGO HEADER -->
  <div class="logo-header">
    <img src="yihyun12.png" alt="Company Logo">
  </div>

<div class="container">

  <!-- USER LOGIN/REGISTER -->
  <div id="userPage" class="auth-container">
    <div class="auth-box">
      <!-- LOGIN -->
      <div class="form-box" id="loginForm">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST" id="loginFormElement">
          <input type="text" name="username" id="loginUsername" placeholder="username" required>
          <input type="password" name="password" id="loginPassword" placeholder="password" required>
          <button class="btn primary" id="loginBtn" type="submit">Login</button>
        </form>
        <p>Don't have an account? <button id="tabRegister" class="switch-btn" type="button">Sign up</button></p>
        <p class="link" id="goToAdminLogin">Admin Login</p>
      </div>

      <!-- REGISTER -->
      <div class="form-box hidden fade" id="registerForm">
        <h2>REGISTER</h2>
        <form action="register.php" method="POST" id="registerFormElement">
          <input type="text" name="username" id="regUsername" placeholder="username" required>
          <input type="password" name="password" id="regPassword" placeholder="password" required>
          <button class="btn secondary" id="registerBtn" type="submit">Register</button>
        </form>
        <p>Already have an account? <button id="tabLogin" class="switch-btn" type="button">Login</button></p>
      </div>

      <div class="welcome-side" id="userWelcome">
        <h2>HELLO USER!</h2>
      </div>
    </div>
  </div>

  <!-- USER TRACKER -->
  <div id="trackerPage" class="hidden">
    <h2 class="center-text">WORKFORCE ATTENDANCE</h2>
    <p class="center-text">Welcome, <span id="currentUser"></span> 🚀</p>
    <select id="status">
      <option value="Present">Present</option>
    </select>
    <button class="btn primary" id="markBtn">Attendance</button>

    <h3>Your Attendance</h3>
    <table id="attendanceTable">
      <tr><th>Date</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>
    </table>

    <button class="btn danger" id="logoutBtn">Logout</button>
  </div>

  <!-- ADMIN LOGIN -->
  <div id="adminLoginPage" class="auth-container hidden">
    <div class="auth-box">
      <div class="form-box" id="adminForm">
        <h2>ADMIN LOGIN</h2>
        <input type="text" id="adminUsername" placeholder="Admin Username">
        <input type="password" id="adminPassword" placeholder="Admin Password">
        <button class="btn primary" id="adminLoginBtn">Login as Admin</button>
        <p><button id="backToUserLogin" class="switch-btn">Back to User Login</button></p>
      </div>
      <div class="welcome-side admin-welcome">
        <h2>HELLO ADMIN!</h2>
      </div>
    </div>
  </div>

  <!-- ADMIN PAGE -->
  <div id="adminPage" class="hidden">
    <h2>Admin Panel - Employee Attendance</h2>
    <table id="adminTable">
      <tr>
        <th>Employee</th>
        <th>Status</th>
        <th>Date</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
    </table>

    <h3>Set Attendance</h3>
    <select id="attendanceUser"></select>
    <input type="date" id="attendanceDate" value="">
    <select id="attendanceStatus">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="setAttendanceBtn">Set Attendance</button>

    <button class="btn primary" id="viewCountBtn">View Attendance Summary</button>
    <button class="btn warning" id="viewReportsBtn">View User Reports</button>
    <button class="btn danger" id="adminLogout">Logout</button>
  </div>

  <!-- ADMIN SUMMARY -->
  <div id="attendanceSummaryPage" class="hidden">
    <div class="summary-header">
      <h2>Admin Attendance Summary</h2>
      <select id="summaryDateFilter"></select>
    </div>
    <table id="summaryTable" class="summary-table">
      <tr>
        <th>Name</th>
        <th>Status</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
      </tr>
    </table>
    <button class="btn danger" id="backToAdminBtn">Back to Admin</button>
  </div>

  <!-- POPUPS -->
  <div id="editPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3 id="editPopupText"></h3>
      <div class="popup-actions">
        <button class="approve-btn">Approve</button>
        <button class="unapprove-btn">Unapprove</button>
        <button class="change-date-btn">Change Date</button>
        <button class="cancel-btn">Cancel</button>
      </div>
    </div>
  </div>

  <div id="popup" class="hidden"></div>

  <div id="deleteConfirmPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3>Are you sure you want to delete this user?</h3>
      <div class="popup-actions">
        <button id="confirmDeleteBtn" class="btn danger">Yes</button>
        <button id="cancelDeleteBtn" class="btn secondary">No</button>
      </div>
    </div>
  </div>
</div>

<!-- === CHATBOT & ABOUT US & REPORT === -->
<div id="chatbotIcon">💬</div>
<div id="aboutUsBtn">ℹ️</div>
<div id="reportBtn">⚠️</div>

<div id="chatbotContainer" class="hidden">
  <div id="chatbotHeader">Helper Bot 🤖 <span id="closeChat">✖</span></div>
  <div id="chatbotMessages"></div>
  <div id="chatbotInputArea">
    <input type="text" id="chatbotInput" placeholder="Type your question...">
    <button id="chatbotSend">Send</button>
  </div>
</div>

<!-- About Us Modal -->
<div id="aboutUsModal">
  <div class="modal-content">
    <h2>👨‍💻 Our Web Development Team</h2>
    <p class="subtitle">Meet the passionate developers behind this project</p>

    <div class="team-grid">
      <div class="member">James Dumanhog</div>
      <div class="member">Catherine Querrer</div>
      <div class="member">Princess Esto</div>
      <div class="member">Louie Ruiz</div>
      <div class="member">Mark Saile</div>
      <div class="member">Enzo Merano</div>
      <div class="member">Jovan Teope Jr</div>
      <div class="member">Patrick John Sueno</div>
      <div class="member">Nhierie Dela Torre</div>
      <div class="member">Chris Tagapan</div>
      <div class="member">Laurence Francisco</div>
      <div class="member">Kian Genar</div>
      <div class="member">Jen Constantino</div>
      <div class="member">Said Abdulhakem</div>
    </div>

    <button id="closeAboutUs" class="close-btn">Close</button>
  </div>
</div>


<!-- Report Modal -->
<div id="reportModal">
  <div id="reportContent">
    <h3>Report an Error</h3>
    <textarea id="reportText" placeholder="Describe the error..."></textarea>
    <button id="submitReport">Submit</button>
    <button id="closeReport">Cancel</button>
  </div>
</div>


<!-- ADMIN REPORTS MODAL -->
<div id="reportsModal" class="hidden" style="position:fixed;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:20000;">
  <div style="background:#fff;padding:20px;border-radius:12px;width:90%;max-width:700px;">
    <h2>User Reports</h2>
    <table id="reportsTable" style="width:100%;border-collapse:collapse;margin-top:10px;">
      <tr>
        <th>User</th>
        <th>Report</th>
        <th>Date</th>
      </tr>
    </table>
    <button style="margin-top:10px;" class="btn danger" id="closeReportsBtn">Close</button>
  </div>
</div>


<script src="script.js"></script>

<script>

document.addEventListener("DOMContentLoaded", () => {

  // === REPORT BUTTON (USER SIDE) ===
  const reportBtn = document.getElementById("reportBtn");
  const reportModal = document.getElementById("reportModal");
  const closeReport = document.getElementById("closeReport");
  const submitReport = document.getElementById("submitReport");
  const reportText = document.getElementById("reportText");

  if (reportBtn) reportBtn.addEventListener("click", () => reportModal.classList.add("show"));
  if (closeReport) closeReport.addEventListener("click", () => reportModal.classList.remove("show"));

  if (submitReport) {
    submitReport.addEventListener("click", () => {
      const text = reportText.value.trim();
      if (text === "") return alert("Please describe the error.");

      fetch("save_report.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "report=" + encodeURIComponent(text)
      })
      .then(res => res.text())
     .then(response => {
  response = response.trim(); // REMOVE HIDDEN WHITESPACE
  if (response === "success") {

          alert("Report submitted! ✅");
          reportText.value = "";
          reportModal.classList.remove("show");
        } else {
          alert("❌ Error submitting report: " + response);
        }
      });
    });
  }

}); // ← **IMPORTANT! DON'T DELETE THIS**

  // === ADMIN REPORT VIEWER ===
// === ADMIN REPORT VIEWER (DATABASE VERSION) ===
const viewReportsBtn = document.getElementById("viewReportsBtn");
const reportsModal = document.getElementById("reportsModal");
const closeReportsBtn = document.getElementById("closeReportsBtn");
const reportsTable = document.getElementById("reportsTable");

if (viewReportsBtn) {
  viewReportsBtn.addEventListener("click", () => {
    fetch("get_reports.php")
      .then(res => res.json())
      .then(data => {
        reportsTable.innerHTML = `
          <tr>
            <th>User</th>
            <th>Report</th>
            <th>Date</th>
          </tr>
        `;

        data.forEach(r => {
          const row = document.createElement("tr");
          row.innerHTML = `
            <td>${r.username}</td>
            <td>${r.report_text}</td>
            <td>${r.date_submitted}</td>
          `;
          reportsTable.appendChild(row);
        });

        reportsModal.classList.remove("hidden");
      });
  });
}

if (closeReportsBtn) {
  closeReportsBtn.addEventListener("click", () => {
    reportsModal.classList.add("hidden");
  });
}

  

// === CHATBOT ===
const chatbotIcon = document.getElementById('chatbotIcon');
const chatbotContainer = document.getElementById('chatbotContainer');
const chatbotMessages = document.getElementById('chatbotMessages');
const chatbotInput = document.getElementById('chatbotInput');
const chatbotSend = document.getElementById('chatbotSend');
const closeChat = document.getElementById('closeChat');

let chatHistory = [];

function renderMessages() {
  chatbotMessages.innerHTML = '';
  chatHistory.forEach(m => {
    const msg = document.createElement('div');
    msg.className = m.sender === 'user' ? 'chat-user' : 'chat-bot';
    msg.textContent = m.text;
    chatbotMessages.appendChild(msg);
  });
  chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
}

function addMessage(sender, text) {
  chatHistory.push({ sender, text });
  renderMessages();
}

function botReply(input) {
  const msg = input.toLowerCase();

  // Greetings
  if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey'))
    return '👋 Hello there! Welcome to our Company Attendance Tracker. How can I assist you today?';

  if (msg.includes('good morning'))
    return '☀️ Good morning! Ready to start your productive day?';

  if (msg.includes('good afternoon'))
    return '🌤️ Good afternoon! Don’t forget to check your attendance today.';

  if (msg.includes('good evening'))
    return '🌙 Good evening! Have you already logged your attendance?';

  if (msg.includes('thank'))
    return '😊 You’re welcome! I’m always here to help.';

  // General Questions
  if (msg.includes('what is') && msg.includes('system'))
    return '💻 This system is an Attendance Tracker — it helps manage employee attendance, leaves, and admin monitoring.';

  if (msg.includes('who made') || msg.includes('who created'))
    return '👩‍💻 This project was proudly developed by Group 6 — the amazing team behind this system!';

  if (msg.includes('how does') && msg.includes('work'))
    return '⚙️ It’s simple! Employees log in, mark their attendance, and admins can view or approve attendance records.';

  if (msg.includes('why') && msg.includes('important'))
    return '📊 Attendance tracking ensures fairness, accountability, and accurate payroll records.';

  if (msg.includes('how to') && msg.includes('register'))
    return '📝 To register, go to the login page and click “Sign Up”, then fill in your details.';

  if (msg.includes('how to') && msg.includes('login'))
    return '🔐 Enter your username and password on the Login page, then click “Login” to access your account.';

  if (msg.includes('how to') && msg.includes('attendance'))
    return '📅 To mark attendance, select your status (Present, Absent, or On Leave), then click the “Attendance” button.';

  if (msg.includes('how to') && msg.includes('admin'))
    return '⚙️ Admins can log in from the Admin Login page to manage attendance and user data.';

  // Company Info
  if (msg.includes('about'))
    return '🏢 Our company aims to provide a simple and reliable Attendance Tracking System for better workforce management.';

  if (msg.includes('vision'))
    return '🎯 Our vision is to create a transparent and efficient workplace through modern attendance solutions.';

  if (msg.includes('mission'))
    return '🚀 Our mission is to simplify attendance tracking and empower both employees and admins with accurate data.';

  if (msg.includes('team') || msg.includes('developers'))
    return '👥 Meet our team: Kyo, Yihyun, and Kai — the people behind this system!';

  if (msg.includes('office hours') || msg.includes('schedule'))
    return '🕒 Our office hours are from 8:00 AM to 5:00 PM, Monday to Friday.';

  if (msg.includes('contact') || msg.includes('support'))
    return '📞 For assistance, please contact HR or email support@companytracker.com';

  if (msg.includes('location') || msg.includes('address'))
    return '📍 We are located at 123 Business Avenue, Manila, Philippines.';

  // Errors or Help
  if (msg.includes('error'))
    return '⚠️ Try refreshing the page or contact your admin if the issue persists.';

  if (msg.includes('help'))
    return '💡 You can ask me about login, registration, attendance, admin access, or company information.';

  if (msg.includes('bye') || msg.includes('goodbye'))
    return '👋 Goodbye! Have a great day ahead!';

  // Default
  return "🤔 I'm not sure about that. Try asking like 'How to register?', 'Who made this?', or 'What is this system for?'.";
}


chatbotIcon.addEventListener('click', () => {
  chatbotContainer.classList.toggle('hidden');
  if (!chatbotContainer.classList.contains('hidden')) {
    if (chatHistory.length === 0)
      addMessage('bot', '👋 Hello! I am your helper bot. Ask me about login, register, or attendance!');
    renderMessages();
    chatbotInput.focus();
  }
});

closeChat.addEventListener('click', () => chatbotContainer.classList.add('hidden'));

chatbotSend.addEventListener('click', () => {
  const text = chatbotInput.value.trim();
  if (!text) return;
  addMessage('user', text);
  chatbotInput.value = '';
  setTimeout(() => addMessage('bot', botReply(text)), 500);
});

chatbotInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') chatbotSend.click();
});


// === ABOUT US MODAL ===
const aboutUsBtn = document.getElementById('aboutUsBtn');
const aboutUsModal = document.getElementById('aboutUsModal');
const closeAboutUs = document.getElementById('closeAboutUs');

aboutUsBtn.addEventListener('click', () => aboutUsModal.classList.add('show'));
closeAboutUs.addEventListener('click', () => aboutUsModal.classList.remove('show'));





// === SUBMIT REPORT FIX ===
const submitReport = document.getElementById("submitReport");
const reportText = document.getElementById("reportText");
const reportModal = document.getElementById("reportModal");

if (submitReport) {
  submitReport.addEventListener("click", () => {
    const text = reportText.value.trim();
    if (text === "") {
      alert("Please describe the error.");
      return;
    }

    fetch("save_report.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "report=" + encodeURIComponent(text)
    })
    .then(res => res.text())
    .then(response => {
      response = response.trim();
      if (response === "success") {
        alert("Report submitted! ✅");
        reportText.value = "";
        reportModal.classList.remove("show");
      } else {
        alert("❌ Error submitting report: " + response);
      }
    });
  });
}















const userSelect = document.getElementById("attendanceUser");
const dateInput = document.getElementById("attendanceDate");
const statusSelect = document.getElementById("attendanceStatus");
const setBtn = document.getElementById("setAttendanceBtn");

// Load users sa dropdown
fetch("get_users.php")
  .then(res => res.json())
  .then(users => {
    console.log("✅ Loaded users:", users);
    userSelect.innerHTML = users.map(
      u => `<option value="${u.id}">${u.username}</option>`  // value now = user ID
    ).join('');
  });

// Pag-click ng Set Attendance
setBtn.addEventListener("click", () => {
  const user_id = userSelect.value;
  const status = statusSelect.value;
  const date = dateInput.value;

  console.log("🧩 selectedUserID:", user_id);
  console.log("🧩 selectedStatus:", status);
  console.log("🧩 selectedDate:", date);

  if (!user_id || !status || !date) {
    alert("⚠️ Please fill all fields!");
    return;
  }

  fetch("mark_attendance.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
      user_id: user_id,
      status: status,
      date: date
    })
  })
    .then(res => res.json())
    .then(data => {
      console.log("📩 Response from server:", data);
      alert(data.success ? "✅ " + data.message : "❌ " + data.message);
    })
    .catch(err => console.error("❗ Error:", err));
});

</script>
</body>
</html>