export const ROLE_LABELS: Record<string, string> = {
    super_admin: 'Super Admin',
    foreman: 'Leader/Foreman (PIC)',
    supervisor: 'Supervisor',
    she: 'SHE',
    manager: 'Manager',
    plant_head: 'Plant Head',
};

export const ROLE_SHORT_LABELS: Record<string, string> = {
    super_admin: 'Super Admin',
    foreman: 'Leader/Foreman',
    supervisor: 'Supervisor',
    she: 'SHE',
    manager: 'Manager',
    plant_head: 'Plant Head',
};

export function getRoleLabel(
    roleName?: string | null,
    options?: { short?: boolean },
): string {
    if (!roleName) {
        return 'Tanpa peran';
    }

    const map = options?.short ? ROLE_SHORT_LABELS : ROLE_LABELS;

    return map[roleName] ?? roleName;
}
