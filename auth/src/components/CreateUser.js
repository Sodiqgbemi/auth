import { useState } from "react";
import axios from "axios";
import { useNavigate } from "react-router-dom";



export default function CreateUser() {

  const navigate = useNavigate();
  const [inputs, setInputs] = useState({});

  const handleChange = (event) => {
    const { name, value } = event.target;
    setInputs((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = (event) => {
    event.preventDefault();
    axios.post("http://localhost:8000/api/user/save", inputs).then(function(response){
    console.log(response.data);
    navigate('/');
    });
    
  };

  return (
    <div>
      <h1>Create Users</h1>

      <form onSubmit={handleSubmit}>
        <label>Name:</label>
        <input
          type="text"
          name="name"
          value={inputs.name || ""}
          onChange={handleChange}
        />
        <br />

        <label>Email:</label>
        <input
          type="text"
          name="email"
          value={inputs.email || ""}
          onChange={handleChange}
        />
        <br />

        <label>Mobile:</label>
        <input
          type="text"
          name="mobile"
          value={inputs.mobile || ""}
          onChange={handleChange}
        />
        <br />

        <button type="submit">Save</button>
      </form>
    </div>
  );
}
