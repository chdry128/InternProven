export type PaymentStatus = 'pending' | 'under_review' | 'approved' | 'rejected';

export interface PaymentSetting {
  id: number;
  qr_image_path?: string | null;
  qr_image_url?: string | null;
  merchant_name?: string | null;
  account_name?: string | null;
  account_number?: string | null;
  provider_name?: string | null;
  instructions?: string | null;
  is_active: boolean;
  updated_at?: string;
}

export interface PaymentResubmission {
  resubmitted_at: string;
  previous_transaction_id?: string | null;
  previous_screenshot_path?: string | null;
  previous_admin_note?: string | null;
}

export interface Payment {
  id: number;
  payment_reference: string;
  user_id: number;
  internship_id: number;
  amount: number | string;
  currency: string;
  provider: string;
  transaction_id?: string | null;
  payment_date?: string | null;
  payment_screenshot_path?: string | null;
  screenshot_url?: string | null;
  status: PaymentStatus;
  admin_note?: string | null;
  submitted_at?: string | null;
  verified_by?: number | null;
  verified_at?: string | null;
  resubmission_history?: PaymentResubmission[] | null;
  created_at: string;
  updated_at: string;
  user?: {
    id: number;
    name: string;
    email: string;
    avatar_url?: string | null;
    institution?: string | null;
  };
  internship?: {
    id: number;
    title: string;
    slug: string;
    enrollment_fee?: number | string;
    currency?: string;
    level?: string;
  };
  verifier?: {
    id: number;
    name: string;
  };
}

export interface PaymentStats {
  total: number;
  pending: number;
  under_review: number;
  approved: number;
  rejected: number;
  total_collected: number;
}

