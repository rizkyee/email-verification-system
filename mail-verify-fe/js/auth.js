const Auth = {
  userId: null,
  token: localStorage.getItem("token") || null,

  saveToken(token) {
    this.token = token;
    localStorage.setItem("token", token);
  },

  clear() {
    this.token = null;
    localStorage.removeItem("token");
  }
};
