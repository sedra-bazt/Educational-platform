import { useQuery } from '@tanstack/react-query';
import api from './axiosConfig';

export const useCourses = () => {
  return useQuery({
    queryKey: ['courses'],
    queryFn: async () => {
      const response = await api.get('/courses');
      return response.data;
    },
  });
};
