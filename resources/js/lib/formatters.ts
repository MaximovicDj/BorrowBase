export function formatAttribute(value: unknown): string {
    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    if (value == null || value === '') {
        return '—';
    }

    return typeof value === 'string' ? value : JSON.stringify(value);
}
