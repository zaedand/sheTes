export type RoleSummary = {
    id: number;
    name: string;
    description: string | null;
};

export type DivisionSummary = {
    id: number;
    name: string;
};

export type User = {
    id: number;
    username?: string | null;
    name: string;
    email: string;
    phone?: string | null;
    avatar?: string;
    role_id?: number | null;
    role?: RoleSummary | null;
    division_id?: number | null;
    division?: DivisionSummary | null;
    is_active?: boolean;
    last_login_at?: string | null;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
    [key: string]: unknown;
};

export type AuthAbilities = {
    manageUsers: boolean;
    viewKyt: boolean;
    viewFire: boolean;
};

export type Auth = {
    user: User;
    can: AuthAbilities;
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
