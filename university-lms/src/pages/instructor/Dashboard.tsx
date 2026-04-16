// src/pages/instructor/Dashboard.tsx
import React from 'react';
import { Link } from 'react-router-dom';
import './InstructorDashboard.css';

export default function InstructorDashboard() {
  return (
    <div className="dashboard-wrapper">
      <nav className="sidebar">
        <h2>Instructor Panel</h2>
        <ul>
          <li><Link to="/instructor/add-course">Add New Course</Link></li>
          <li><Link to="/my-courses">My Courses</Link></li>
          <li><Link to="/instructor/reports">Reports</Link></li>
        </ul>
      </nav>

      <main className="content">
        <h1>Welcome back, Instructor!</h1>
        <div className="stats-grid">
          <div className="stat-card"><h3>Total Courses</h3><p>12</p></div>
          <div className="stat-card"><h3>Active Students</h3><p>150</p></div>
          <div className="stat-card"><h3>Total Revenue</h3><p>$3,200</p></div>
        </div>
      </main>
    </div>
  );
}
