import React, { useState } from 'react';
import api from '../../api/axiosConfig';
import { useNavigate } from 'react-router-dom';
import './AddCourse.css';

const AddCourse = () => {
    const [formData, setFormData] = useState({
        title: '',
        descreption: '', // تأكدي من الإملاء هنا
        level: 'Beginner',
        price: 0,
        category_id: 1 // أضفنا هذا الحقل لأنه مطلوب في السيرفر
    });
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setLoading(true);

        // تجهيز البيانات المطابقة تماماً لما نجح في Postman
        const dataToSend = {
            title: formData.title,
            descreption: formData.descreption, // نرسلها بالاسم الذي يتوقعه السيرفر (descreption)
            level: formData.level,
            price: formData.price,
            category_id: formData.category_id
        };

        try {
            console.log("البيانات المرسلة للموقع:", dataToSend);
            await api.post('/courses', dataToSend);
            alert('تم إضافة الكورس بنجاح!');
            navigate('/my-courses');
        } catch (error: any) {
            console.error("خطأ التفاصيل:", error.response?.data);
            alert('فشل في إضافة الكورس: ' + (error.response?.data?.message || 'تحقق من البيانات'));
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="add-course-container">
            <div className="form-card">
                <h2>إضافة كورس جديد</h2>
                <form onSubmit={handleSubmit}>
                    <div className="form-group">
                        <label>عنوان الكورس</label>
                        <input
                            type="text"
                            value={formData.title}
                            onChange={(e) => setFormData({...formData, title: e.target.value})}
                            required
                        />
                    </div>

                    <div className="form-group">
                        <label>الوصف</label>
                        <textarea
                            value={formData.descreption} // تصحيح: الربط مع description
                            onChange={(e) => setFormData({...formData, descreption: e.target.value})}
                            required
                        />
                    </div>

                    <div className="row">
                        <div className="form-group">
                            <label>المستوى</label>
                            <select
                                value={formData.level}
                                onChange={(e) => setFormData({...formData, level: e.target.value})}
                            >
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>
                        </div>

                        <div className="form-group">
                            <label>السعر ($)</label>
                            <input
                                type="number"
                                value={formData.price}
                                onChange={(e) => setFormData({...formData, price: Number(e.target.value)})}
                                required
                            />
                        </div>
                    </div>

                    <button type="submit" className="submit-btn" disabled={loading}>
                        {loading ? 'جاري الحفظ...' : 'إنشاء الكورس'}
                    </button>
                </form>
            </div>
        </div>
    );
};

export default AddCourse;
