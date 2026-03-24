import { useEffect, useState } from "react";

export default function Dashboard() {
  const [expenses, setExpenses] = useState([]);
  const user = JSON.parse(localStorage.getItem("user"));

  useEffect(() => {
    fetch(`http://localhost/expense-api/api/expenses/get.php?user_id=${user.id}`)
      .then(res => res.json())
      .then(data => setExpenses(data.data));
  }, []);

  return (
    <div>
      <h2>Dashboard</h2>

      {expenses.map(exp => (
        <div key={exp.id}>
          <p>{exp.description} - Rs {exp.amount}</p>
        </div>
      ))}
    </div>
  );
  
}
const deleteExpense = async (id) => {
  await fetch("http://localhost/expense-api/api/expenses/delete.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      id,
      user_id: user.id
    })
  });

  window.location.reload();
};