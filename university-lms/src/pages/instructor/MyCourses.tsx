import React, { useEffect, useState } from 'react';
import api from '../../api/axiosConfig';

import './Mycourses.css'

const MyCourses = () => {
  const [courses, setCourses] = useState<any[]>([]); // تحديد النوع كمصفوفة
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api.get('/my-courses')
      .then((res) => {
        // إذا كان لارافيل يغلف البيانات بـ 'data' تأكدي من استخدام res.data.data
        // هنا نفترض أن res.data هو مصفوفة الكورسات مباشرة
        setCourses(Array.isArray(res.data) ? res.data : []);
        setLoading(false);
      })
      .catch((err) => {
        console.error("خطأ في جلب الكورسات:", err);
        setLoading(false);
      });
  }, []);

  const handleDelete = async (id: number) => {
    if (window.confirm('هل أنت متأكد من حذف هذا الكورس؟')) {
      try {
        await api.delete(`/courses/${id}`);
        setCourses(courses.filter((course) => course.id !== id));
      } catch (err) {
        alert('حدث خطأ أثناء الحذف');
      }
    }
  };

  return (
    <div className="courses-container">
      <h2>My courses</h2>
      {loading ? <p>جاري التحميل...</p> : (
        <div className="stats-grid">
          {courses.length > 0 ? (
            courses.map((course: any) => (
             // داخل الـ map
                <div key={course.id} className="stat-card">
                <h3>{course.title || "بدون عنوان"}</h3>
                <p style={{ color: '#ccc', flexGrow: 1 }}>
                    {course.descreption
                    ? (course.descreption.length > 50 ? course.descreption.substring(0, 50) + '...' : course.descreption)
                    : "لا يوجد وصف"}
                </p>
                <div style={{ marginTop: '20px', display: 'flex', gap: '10px' }}>
                    <button onClick={() => handleDelete(course.id)} className="delete-btn">حذف</button>
                </div>
                </div>
            ))
          ) : (
            <p>لا توجد كورسات لعرضها حالياً.</p>
          )}
        </div>
      )}
    </div>
  );
};

export default MyCourses;
