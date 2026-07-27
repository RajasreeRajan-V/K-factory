document.addEventListener("DOMContentLoaded", () => {

  // ── Element refs ──────────────────────────────────────────────────
  const chatIcon       = document.getElementById("chatIcon");
  const chatModal      = document.getElementById("chatModal");
  const chatClose = document.querySelector(".chat-close");
  const chatMessages   = document.getElementById("chatMessages");
  const userInput      = document.getElementById("userInput");
  const sendBtn        = document.getElementById("sendBtn");
  const socialToggle   = document.getElementById("socialToggle");
  const floatingSocial = document.getElementById("floatingSocial");

  // ── Mobile social toggle (lottie button) ─────────────────────────
  if (socialToggle && floatingSocial) {
    socialToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      floatingSocial.classList.toggle("expanded");
    });

    document.addEventListener("click", (e) => {
      if (!floatingSocial.contains(e.target)) {
        floatingSocial.classList.remove("expanded");
      }
    });
  }
  
  // ── Helpers ───────────────────────────────────────────────────────
  const scrollToBottom = () =>
    chatMessages.scrollTo({ top: chatMessages.scrollHeight, behavior: "smooth" });

  function addMessage(content, sender, isHTML = false) {
    const div = document.createElement("div");
    div.classList.add("message", sender);
    if (isHTML) div.innerHTML = content;
    else        div.textContent = content;
    chatMessages.appendChild(div);
    scrollToBottom();
    return div;
  }

  function showTyping() {
    const div = document.createElement("div");
    div.classList.add("message", "bot", "typing-indicator");
    div.innerHTML = `<span class="typing">
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </span>`;
    chatMessages.appendChild(div);
    scrollToBottom();
    return div;
  }

  // ── Greeting ──────────────────────────────────────────────────────
  const greetings = [
    `👋 Hi there! Welcome to <strong>K Factory Interiors</strong>!`,
    `✨ Welcome to K Factory! How can we help you today?`,
    `😊 Hello! Thanks for visiting <strong>K Factory Interiors</strong>!`,
    `🌟 Hi! Thinking about transforming your space?`,
  ];

  function greetUser() {
    const greeting = greetings[Math.floor(Math.random() * greetings.length)];
    addMessage(greeting, "bot", true);
    setTimeout(() => addMessage(`🤖 I'm your K Factory virtual assistant — here to help with <strong>Commercial &amp; Residential Interior</strong> queries.`, "bot", true), 800);
    setTimeout(() => addMessage(`How would you like to reach us?<br><br>👇 Choose an option below:`, "bot", true), 1600);
    setTimeout(showOptionButtons, 2000);
  }

  // ── Quick option buttons ──────────────────────────────────────────
  function showOptionButtons() {
    const wrap = document.createElement("div");
    wrap.classList.add("bot-options");
    wrap.innerHTML = `
      <button class="opt-btn" data-type="whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
      <button class="opt-btn" data-type="call"><i class="fas fa-phone"></i> Call Us</button>
      <button class="opt-btn" data-type="instagram"><i class="fab fa-instagram"></i> Instagram</button>
      <button class="opt-btn" data-type="facebook"><i class="fab fa-facebook"></i> Facebook</button>
      <button class="opt-btn" data-type="services"><i class="fas fa-paint-roller"></i> Services</button>
      <button class="opt-btn" data-type="portfolio"><i class="fas fa-images"></i> Portfolio</button>
      <button class="opt-btn" data-type="quote"><i class="fas fa-tag"></i> Get a Quote</button>
    `;
    chatMessages.appendChild(wrap);
    scrollToBottom();
    wrap.querySelectorAll(".opt-btn").forEach((btn) =>
      btn.addEventListener("click", () => handleQuickOption(btn.dataset.type))
    );
  }

  const quickReplies = {
    whatsapp:  `<a href="https://wa.me/919061701937" target="_blank"><i class="fab fa-whatsapp"></i> Chat with us on WhatsApp</a>`,
    call:      `<a href="tel:+919061701937"><i class="fas fa-phone"></i> Call us: +91 906 170 1937</a>`,
    instagram: `<a href="https://www.instagram.com/kfactory_interiors?utm_source=qr&igsh=c3QxcW5mNGV6N2k0" target="_blank"><i class="fab fa-instagram"></i> Follow us on Instagram</a>`,
    facebook:  `<a href="https://m.facebook.com/61552164827845/" target="_blank"><i class="fab fa-facebook"></i> Visit our Facebook Page</a>`,
    services:  `<i class="fas fa-paint-roller"></i> K Factory specialises in <strong>Commercial &amp; Residential Interiors</strong>. We handle end-to-end design and execution.<br><br><a href="/services"><i class="fas fa-arrow-right"></i> View Our Services</a>`,
    portfolio: `<i class="fas fa-images"></i> Check out our completed projects in the <a href="/projects">Gallery</a>!`,
    quote:     `<i class="fas fa-tag"></i> For a customised estimate, reach out directly:<br><a href="https://wa.me/919061701937" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp us</a> or <a href="tel:+919061701937"><i class="fas fa-phone"></i> Call +91 906 170 1937</a>`,
  };

  function handleQuickOption(type) {
    addMessage(quickReplies[type] || "Sorry, something went wrong.", "bot", true);
  }

  // ── Keyword map ───────────────────────────────────────────────────
  const keywordMap = [
    { words: ["hello", "hi", "hey", "good morning", "good evening"],
      reply: `😊 Hey there! Welcome to K Factory Interiors. How can we assist you today?` },
    { words: ["whatsapp", "wa"],         reply: quickReplies.whatsapp },
    { words: ["call", "phone", "number", "contact"], reply: quickReplies.call },
    { words: ["instagram", "insta"],     reply: quickReplies.instagram },
    { words: ["facebook", "fb"],         reply: quickReplies.facebook },
    { words: ["service", "interior", "design", "commercial", "residential", "work"],
      reply: quickReplies.services },
    { words: ["project", "gallery", "portfolio", "photo"],
      reply: quickReplies.portfolio },
    { words: ["price", "cost", "quote", "estimate", "rate", "budget"],
      reply: quickReplies.quote },
    { words: ["location", "address", "where", "office"],
      reply: `📍 Please reach out and we'll share our location details.<br><a href="https://wa.me/919061701937" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp us</a>` },
    { words: ["about", "who are you", "company", "team"],
      reply: `🏢 K Factory is a premier interior design firm specialising in <strong>Commercial &amp; Residential Interiors</strong>. We bring your spaces to life!` },
    { words: ["help", "support", "assist"],
      reply: `🎧 I can connect you to our team via WhatsApp, Phone, Instagram, or Facebook. Which do you prefer?` },
    { words: ["book", "consult", "appointment", "meeting", "visit"],
      reply: `📅 To book a consultation, reach us directly:<br><a href="https://wa.me/919061701937" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp us</a> or <a href="tel:+919061701937"><i class="fas fa-phone"></i> Call us</a>` },
    { words: ["thank", "thanks", "thankyou"],
      reply: `🙏 You're welcome! Feel free to reach out anytime. We're happy to help!` },
    { words: ["bye", "goodbye", "see you"],
      reply: `👋 Goodbye! Feel free to come back anytime. Have a great day!` },
  ];

  function getKeywordReply(text) {
    const lower = text.toLowerCase();
    for (const entry of keywordMap) {
      if (entry.words.some((w) => lower.includes(w))) return entry.reply;
    }
    return null;
  }

  // ── Handle typed input ────────────────────────────────────────────
  function handleUserInput() {
    const text = userInput.value.trim();
    if (!text) return;
    addMessage(text, "user");
    userInput.value = "";
    const typingEl = showTyping();
    setTimeout(() => {
      typingEl.remove();
      const reply = getKeywordReply(text);
      if (reply) {
        addMessage(reply, "bot", true);
      } else {
        addMessage(`🤔 I'm not sure I understand that. You can ask about our services, portfolio, pricing, or reach us directly.`, "bot", true);
        setTimeout(() => {
          addMessage(`👇 You can choose one of these:`, "bot", true);
          setTimeout(showOptionButtons, 400);
        }, 500);
      }
    }, 1000);
  }

  // ── Open / close ──────────────────────────────────────────────────
  function openChat() {
    chatModal.style.display = "flex";
    chatMessages.innerHTML = "";
    greetUser();
  }

  function closeChat() {
    chatModal.style.display = "none";
  }

  // Desktop lottie icon (right) — opens chat directly
  if (chatIcon) {
    chatIcon.addEventListener("click", (e) => {
      e.stopPropagation();
      chatModal.style.display === "flex" ? closeChat() : openChat();
    });
  }

  if (chatClose) chatClose.addEventListener("click", closeChat);

  // Click outside modal closes it
  window.addEventListener("click", (e) => {
    if (
      chatModal.style.display === "flex" &&
      !chatModal.querySelector(".chat-modal-content").contains(e.target) &&
      e.target !== chatIcon
    ) {
      closeChat();
    }
  });

  // Stop clicks inside modal bubbling to window
  chatModal.querySelector(".chat-modal-content").addEventListener("click", (e) =>
    e.stopPropagation()
  );

  // Send events
  sendBtn.addEventListener("click", handleUserInput);
  userInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") handleUserInput();
  });

});