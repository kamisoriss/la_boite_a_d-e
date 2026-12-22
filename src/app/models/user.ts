export interface User {
  id_users: number;
  first_name: string;
  last_name: string | null;
  email: string;
  id_role: number;
  role?: {
    id_role: number;
    role_name: string;
  };
}
