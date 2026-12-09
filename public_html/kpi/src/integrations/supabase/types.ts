export type Json =
  | string
  | number
  | boolean
  | null
  | { [key: string]: Json | undefined }
  | Json[]

export type Database = {
  // Allows to automatically instantiate createClient with right options
  // instead of createClient<Database, { PostgrestVersion: 'XX' }>(URL, KEY)
  __InternalSupabase: {
    PostgrestVersion: "14.15"
  }
  public: {
    Tables: {
      portal_audit_log: {
        Row: {
          action: string
          detail: Json | null
          id: number
          ip: string | null
          role: string | null
          target: string | null
          ts: number
          uid: string | null
        }
        Insert: {
          action: string
          detail?: Json | null
          id?: number
          ip?: string | null
          role?: string | null
          target?: string | null
          ts: number
          uid?: string | null
        }
        Update: {
          action?: string
          detail?: Json | null
          id?: number
          ip?: string | null
          role?: string | null
          target?: string | null
          ts?: number
          uid?: string | null
        }
        Relationships: []
      }
      portal_employees: {
        Row: {
          active: boolean
          deleted_at: number | null
          department: string | null
          designation: string | null
          dob: string | null
          doc: Json
          doj: string | null
          email: string | null
          emp_type: string
          id: string
          manager_id: string | null
          mobile: string | null
          name: string
          role_name: string | null
          updated_at: number
          updated_by: string | null
          version: number
        }
        Insert: {
          active?: boolean
          deleted_at?: number | null
          department?: string | null
          designation?: string | null
          dob?: string | null
          doc?: Json
          doj?: string | null
          email?: string | null
          emp_type?: string
          id: string
          manager_id?: string | null
          mobile?: string | null
          name?: string
          role_name?: string | null
          updated_at?: number
          updated_by?: string | null
          version?: number
        }
        Update: {
          active?: boolean
          deleted_at?: number | null
          department?: string | null
          designation?: string | null
          dob?: string | null
          doc?: Json
          doj?: string | null
          email?: string | null
          emp_type?: string
          id?: string
          manager_id?: string | null
          mobile?: string | null
          name?: string
          role_name?: string | null
          updated_at?: number
          updated_by?: string | null
          version?: number
        }
        Relationships: []
      }
      portal_managers: {
        Row: {
          active: boolean
          dept: string | null
          email: string | null
          mid: string
          name: string
          team: Json
          updated_at: number
          version: number
        }
        Insert: {
          active?: boolean
          dept?: string | null
          email?: string | null
          mid: string
          name?: string
          team?: Json
          updated_at?: number
          version?: number
        }
        Update: {
          active?: boolean
          dept?: string | null
          email?: string | null
          mid?: string
          name?: string
          team?: Json
          updated_at?: number
          version?: number
        }
        Relationships: []
      }
      portal_otp_requests: {
        Row: {
          attempts: number
          consumed: boolean
          created_at: number
          expires_at: number
          id: number
          identifier: string
          ip: string | null
          last_sent_at: number
          purpose: string
        }
        Insert: {
          attempts?: number
          consumed?: boolean
          created_at: number
          expires_at: number
          id?: number
          identifier: string
          ip?: string | null
          last_sent_at?: number
          purpose?: string
        }
        Update: {
          attempts?: number
          consumed?: boolean
          created_at?: number
          expires_at?: number
          id?: number
          identifier?: string
          ip?: string | null
          last_sent_at?: number
          purpose?: string
        }
        Relationships: []
      }
      portal_sessions: {
        Row: {
          created_at: number
          csrf: string
          expires_at: number
          ip: string | null
          last_seen: number
          ref_id: string | null
          role: string
          token_hash: string
          ua: string | null
          uid: string
        }
        Insert: {
          created_at: number
          csrf: string
          expires_at: number
          ip?: string | null
          last_seen: number
          ref_id?: string | null
          role: string
          token_hash: string
          ua?: string | null
          uid: string
        }
        Update: {
          created_at?: number
          csrf?: string
          expires_at?: number
          ip?: string | null
          last_seen?: number
          ref_id?: string | null
          role?: string
          token_hash?: string
          ua?: string | null
          uid?: string
        }
        Relationships: []
      }
      portal_settings: {
        Row: {
          doc: Json
          skey: string
          updated_at: number
          updated_by: string | null
          version: number
        }
        Insert: {
          doc?: Json
          skey: string
          updated_at?: number
          updated_by?: string | null
          version?: number
        }
        Update: {
          doc?: Json
          skey?: string
          updated_at?: number
          updated_by?: string | null
          version?: number
        }
        Relationships: []
      }
      portal_users: {
        Row: {
          active: boolean
          created_at: number
          email: string | null
          emp_id: string | null
          last_login: number | null
          mobile: string | null
          ref_id: string | null
          role: string
          uid: string
        }
        Insert: {
          active?: boolean
          created_at?: number
          email?: string | null
          emp_id?: string | null
          last_login?: number | null
          mobile?: string | null
          ref_id?: string | null
          role: string
          uid: string
        }
        Update: {
          active?: boolean
          created_at?: number
          email?: string | null
          emp_id?: string | null
          last_login?: number | null
          mobile?: string | null
          ref_id?: string | null
          role?: string
          uid?: string
        }
        Relationships: []
      }
    }
    Views: {
      [_ in never]: never
    }
    Functions: {
      [_ in never]: never
    }
    Enums: {
      [_ in never]: never
    }
    CompositeTypes: {
      [_ in never]: never
    }
  }
}

type DatabaseWithoutInternals = Omit<Database, "__InternalSupabase">

type DefaultSchema = DatabaseWithoutInternals[Extract<keyof Database, "public">]

export type Tables<
  DefaultSchemaTableNameOrOptions extends
    | keyof (DefaultSchema["Tables"] & DefaultSchema["Views"])
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof (DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"] &
        DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Views"])
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? (DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"] &
      DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Views"])[TableName] extends {
      Row: infer R
    }
    ? R
    : never
  : DefaultSchemaTableNameOrOptions extends keyof (DefaultSchema["Tables"] &
        DefaultSchema["Views"])
    ? (DefaultSchema["Tables"] &
        DefaultSchema["Views"])[DefaultSchemaTableNameOrOptions] extends {
        Row: infer R
      }
      ? R
      : never
    : never

export type TablesInsert<
  DefaultSchemaTableNameOrOptions extends
    | keyof DefaultSchema["Tables"]
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"]
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"][TableName] extends {
      Insert: infer I
    }
    ? I
    : never
  : DefaultSchemaTableNameOrOptions extends keyof DefaultSchema["Tables"]
    ? DefaultSchema["Tables"][DefaultSchemaTableNameOrOptions] extends {
        Insert: infer I
      }
      ? I
      : never
    : never

export type TablesUpdate<
  DefaultSchemaTableNameOrOptions extends
    | keyof DefaultSchema["Tables"]
    | { schema: keyof DatabaseWithoutInternals },
  TableName extends DefaultSchemaTableNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"]
    : never = never,
> = DefaultSchemaTableNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaTableNameOrOptions["schema"]]["Tables"][TableName] extends {
      Update: infer U
    }
    ? U
    : never
  : DefaultSchemaTableNameOrOptions extends keyof DefaultSchema["Tables"]
    ? DefaultSchema["Tables"][DefaultSchemaTableNameOrOptions] extends {
        Update: infer U
      }
      ? U
      : never
    : never

export type Enums<
  DefaultSchemaEnumNameOrOptions extends
    | keyof DefaultSchema["Enums"]
    | { schema: keyof DatabaseWithoutInternals },
  EnumName extends DefaultSchemaEnumNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[DefaultSchemaEnumNameOrOptions["schema"]]["Enums"]
    : never = never,
> = DefaultSchemaEnumNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[DefaultSchemaEnumNameOrOptions["schema"]]["Enums"][EnumName]
  : DefaultSchemaEnumNameOrOptions extends keyof DefaultSchema["Enums"]
    ? DefaultSchema["Enums"][DefaultSchemaEnumNameOrOptions]
    : never

export type CompositeTypes<
  PublicCompositeTypeNameOrOptions extends
    | keyof DefaultSchema["CompositeTypes"]
    | { schema: keyof DatabaseWithoutInternals },
  CompositeTypeName extends PublicCompositeTypeNameOrOptions extends {
    schema: keyof DatabaseWithoutInternals
  }
    ? keyof DatabaseWithoutInternals[PublicCompositeTypeNameOrOptions["schema"]]["CompositeTypes"]
    : never = never,
> = PublicCompositeTypeNameOrOptions extends {
  schema: keyof DatabaseWithoutInternals
}
  ? DatabaseWithoutInternals[PublicCompositeTypeNameOrOptions["schema"]]["CompositeTypes"][CompositeTypeName]
  : PublicCompositeTypeNameOrOptions extends keyof DefaultSchema["CompositeTypes"]
    ? DefaultSchema["CompositeTypes"][PublicCompositeTypeNameOrOptions]
    : never

export const Constants = {
  public: {
    Enums: {},
  },
} as const
