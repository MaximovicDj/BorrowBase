export type User = {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type UserDetails = Pick<User, 'id' | 'name' | 'email'> & {
    joined: string | null;
    status: boolean;
    roles: (Permission & { permissions?: Permission[] })[];
};

export type Auth = {
    user: User | null;
    roles: string[];
    permissions: Permission[];
    permissionNames: Readonly<Record<string, string>>;
};

export type Permission = {
    id: number;
    name: string;
};
