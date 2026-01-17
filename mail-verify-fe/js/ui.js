const UI = {
  // Helpers untuk ganti halaman
  switchPage(page) {
    document.getElementById("login-section").style.display = "none";
    document.getElementById("register-section").style.display = "none";
    document.getElementById("otp-section").style.display = "none";
    document.getElementById("app-container").style.display = "flex";
    document.getElementById("dashboard-section").style.display = "none";
    document.body.className = "login-register";

    const visualTitle = document.getElementById("visual-title");
    const visualDesc = document.getElementById("visual-desc");
    const visualBadge = document.getElementById("visual-badge");

    if (page === 'login') {
      document.getElementById("login-section").style.display = "block";
      visualTitle.innerHTML = "Akses Panel<br>Lebih Aman.";
      visualBadge.innerHTML = '<i class="fa-solid fa-shield-check"></i> Enterprise Security';
    } else if (page === 'register') {
      document.getElementById("register-section").style.display = "block";
      visualTitle.innerHTML = "Bergabunglah<br>Bersama Kami.";
      visualBadge.innerHTML = '<i class="fa-solid fa-user-plus"></i> Free Access';
    } else if (page === 'otp') {
      document.getElementById("otp-section").style.display = "block";
      visualTitle.innerHTML = "Cek Email<br>Anda.";
      visualBadge.innerHTML = '<i class="fa-solid fa-envelope-open-text"></i> Verification';
    }
  },

  showAlert(msg, type = 'success') {
    const container = document.getElementById("alert-container");
    const icon = type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation';
    container.innerHTML = `
      <div class="alert-modern alert-${type}">
        <i class="fa-solid ${icon}"></i>
        <span>${msg}</span>
      </div>
    `;
    setTimeout(() => { container.innerHTML = ''; }, 5000);
  },

  async register() {
    const data = {
      username: document.getElementById("reg-username").value,
      email: document.getElementById("reg-email").value,
      password: document.getElementById("reg-password").value
    };

    const res = await Api.post("/register", data);
    
    if(res.status) {
        this.showAlert(res.message, 'success');
        setTimeout(() => this.switchPage('login'), 2000);
    } else {
        this.showAlert(res.message || "Registrasi Gagal", 'error');
    }
  },

  async login() {
    const data = {
      username: document.getElementById("login-username").value,
      password: document.getElementById("login-password").value
    };

    const res = await Api.post("/login", data);

    if (res.status) {
      Auth.userId = res.user_id;
      this.showAlert("Login Berhasil! Silakan cek OTP", 'success');
      this.switchPage('otp');
    } else {
      this.showAlert(res.message || "Kredensial salah", 'error');
    }
  },

  async verifyOtp() {
    const res = await Api.post("/otp/verify", {
      user_id: Auth.userId,
      otp: document.getElementById("otp-code").value
    });

    if (res.status && res.token) {
      Auth.saveToken(res.token);
      this.showAlert("Verifikasi Berhasil!", 'success');
      this.showMe();
    } else {
      this.showAlert(res.message || "OTP Salah", 'error');
    }
  },

  async resendOtp() {
    const res = await Api.post("/otp/resend", {
      user_id: Auth.userId
    });
    this.showAlert(res.message, res.status ? 'success' : 'error');
  },

  async showMe() {
    const res = await Api.get("/me", Auth.token);
    
    if (res.username) {
        document.getElementById("app-container").style.display = "none";
        document.getElementById("dashboard-section").style.display = "block";
        document.body.className = "dashboard-mode";

        document.getElementById("user-welcome").innerText = `Halo, ${res.username}!`;
        document.getElementById("stat-username").innerText = res.username;
        document.getElementById("stat-email").innerText = res.email;
    } else {
        Auth.clear();
        this.switchPage('login');
    }
  },

  async logout() {
    await Api.post("/logout", {}, Auth.token);
    Auth.clear();
    location.reload();
  }
};