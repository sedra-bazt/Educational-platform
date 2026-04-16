import { useCourses } from '../api/hooks';
import './Courses.css';
export default function Courses() {
  const { data, isLoading, error } = useCourses();

  if (isLoading) return <p>جاري تحميل الكورسات...</p>;
  if (error) return <p>حدث خطأ في تحميل البيانات!</p>;

  return (
    <div className="course-list">
      <h1 style={{textAlign:"center",color:"#fff"}}>Courses Availible</h1>
      {data?.map((course: any) => (
        <div key={course.id} className="course-card" style={{ border: '1px solid #ccc', margin: '10px', padding: '10px' }}>
          <h2>{course.title}</h2>
          <p><strong>الوصف:</strong> {course.descreption}</p>
          <p><strong>السعر:</strong> {course.price} $</p>
          <p><strong>المستوى:</strong> {course.level}</p>
          <p><strong>المدرب:</strong> {course.instructor.name}</p>
        </div>
      ))}
    </div>
  );
}
