import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import api from '../api/axiosConfig';
import './Login.css'; // سنستخدم نفس ملف الـ CSS الخاص باللوجن

export default function Register() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'student',
  });
  const navigate = useNavigate();

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await api.post('/register', formData);
      navigate('/login'); // التوجه لصفحة الدخول بعد التسجيل
    } catch (err: any) {
      alert(err.response?.data?.message || 'خطأ في عملية التسجيل');
    }
  };

  return (
    <section className="login-section">
      <div className="login-box">
        <form onSubmit={handleRegister}>
          <h2>Register</h2>

          <div className="input-box">
            <input type="text" required onChange={(e) => setFormData({...formData, name: e.target.value})} />
            <label>Name</label>
          </div>

          <div className="input-box">
            <input type="email" required onChange={(e) => setFormData({...formData, email: e.target.value})} />
            <label>Email</label>
          </div>

          <div className="input-box">
            <input type="password" required onChange={(e) => setFormData({...formData, password: e.target.value})} />
            <label>Password</label>
          </div>

          <div className="input-box">
            <input type="password" required onChange={(e) => setFormData({...formData, password_confirmation: e.target.value})} />
            <label>Confirm Password</label>
          </div>

          <div className="input-box">
                <select
                    onChange={(e) => setFormData({...formData, role: e.target.value})}
                    style={{ background: 'transparent', color: '#fff', border: 'none', width: '100%' }}
                >
                    <option value="student" style={{color: '#000'}}>Student</option>
                    <option value="instructor" style={{color: '#000'}}>Instructor</option>
            </select>
            </div>



          <button type="submit">Register</button>

          <div className="register-link">
            <p>Already have an account? <Link to="/login">Login</Link></p>
          </div>
        </form>
      </div>
    </section>
  );
}
