import { useEffect, useState } from "react";
import axios from "axios";
import { useNavigate, useParams } from "react-router-dom";

export default function EditUser() {
  const navigate = useNavigate();
  const { id } = useParams();

  const [inputs, setInputs] = useState({
    name: "",
    email: "",
    mobile: "",
  });

  useEffect(() => {
    fetchUser();
  }, []);

  const fetchUser = async () => {
    const response = await axios.get(
      `http://localhost:8000/api/user/${id}`
    );

    setInputs({
      name: response.data.name || "",
      email: response.data.email || "",
      mobile: response.data.mobile || "",
    });
  };

  const handleChange = (e) => {
    const { name, value } = e.target;
    setInputs((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    await axios.put(
      `http://localhost:8000/api/user/${id}/edit`,
      inputs
    );

    navigate("/");
  };

  return (
    <div>
      <h1>Edit User</h1>

      <form onSubmit={handleSubmit}>
        <label>Name:</label>
        <input
          type="text"
          name="name"
          value={inputs.name}
          onChange={handleChange}
        />

        <br />

        <label>Email:</label>
        <input
          type="text"
          name="email"
          value={inputs.email}
          onChange={handleChange}
        />

        <br />

        <label>Mobile:</label>
        <input
          type="text"
          name="mobile"
          value={inputs.mobile}
          onChange={handleChange}
        />

        <br />

        <button type="submit">Update</button>
      </form>
    </div>
  );
}
