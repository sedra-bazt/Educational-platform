import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import React from 'react';
import Login from './pages/Login';
import Register from './pages/Register';
import Courses from './pages/Courses';
import InstructorDashboard from './pages/instructor/Dashboard'; // استيراد الصفحة الجديدة
import MyCourses from './pages/instructor/MyCourses';
import AddCourse from './pages/instructor/AddCourse';
import { Navigate } from 'react-router-dom';

// مكون لحماية مسارات المدرب
const InstructorRoute = ({ children }: { children: React.ReactNode }) => {
  const role = localStorage.getItem('role');

  if (role !== 'instructor') {
    return <Navigate to="/courses" replace />;
  }

  return <>{children}</>; // نغلفها بـ Fragment لضمان التوافق
};
function App() {
  return (
    <Router>
      <Routes>
        {/* المسارات العامة */}
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/courses" element={<Courses />} />
        <Route path="/my-courses" element={<MyCourses />} />

        {/* مسار المدرب المحمي */}
        <Route
          path="/instructor/dashboard"
          element={
            <InstructorRoute>
              <InstructorDashboard />
            </InstructorRoute>
          }
        />
        <Route
            path="/instructor/add-course"
            element={
            <InstructorRoute>
                <AddCourse />
            </InstructorRoute>
            }
        />
        {/* مسار افتراضي في حال كان الرابط خطأ */}
        <Route path="/" element={<Login />} />
      </Routes>
    </Router>
  );
}

export default App;
