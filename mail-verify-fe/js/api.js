const BASE_URL = "http://127.0.0.1:8000/api";

const Api = {
  async post(url, data, token = null) {
    return fetch(`${BASE_URL}${url}`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
      body: JSON.stringify(data),
    }).then((r) => r.json());
  },

  async get(url, token) {
    return fetch(`${BASE_URL}${url}`, {
      headers: { Authorization: `Bearer ${token}` },
    }).then((r) => r.json());
  },
};
