import type { Response } from "./Response";
import type { User } from "./User";

export interface Question {
  id: string | number;
  title: string;
  body: string;
  user_id: string;
  created_at:string
  updated_at:string
  user:User
  responses:Response[]
}
