import { useState } from "react";
import { loginUser } from "../api/api";

export default function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const handleLogin = async () => {
    const res = await loginUser({ email, password });

    if (res.status === "success") {
      localStorage.setItem("user", JSON.stringify(res.user));
      window.location.href = "/dashboard";
    } else {
      alert(res.message);
    }
  };

  return (
    <div>
      <h2>Login</h2>
      <input placeholder="Email" onChange={e => setEmail(e.target.value)} />
      <input type="password" placeholder="Password" onChange={e => setPassword(e.target.value)} />
      <button onClick={handleLogin}>Login</button>
    </div>
  );
}
const user = JSON.parse(localStorage.getItem("user"));
