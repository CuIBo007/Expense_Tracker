import { useState } from "react";

export default function ExpenseForm({ userId, refresh }) {
  const [amount, setAmount] = useState("");
  const [description, setDescription] = useState("");

  const addExpense = async () => {
    await fetch("http://localhost/expense-api/api/expenses/add.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({
        user_id: userId,
        category_id: 1,
        amount,
        description,
        date: new Date().toISOString().slice(0, 10)
      })
    });

    refresh();
  };

  return (
    <div>
      <input placeholder="Amount" onChange={e => setAmount(e.target.value)} />
      <input placeholder="Description" onChange={e => setDescription(e.target.value)} />
      <button onClick={addExpense}>Add</button>
    </div>
  );
}