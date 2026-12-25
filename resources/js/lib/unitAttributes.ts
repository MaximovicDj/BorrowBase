import type { EquipmentUnit } from '@/types/equipment-unit';

type AttributeRow = { id: number; key: string; value: string };

function inputValue(value: unknown): string {
    if (value == null) return '';
    return typeof value === 'string' ? value : JSON.stringify(value);
}

export function attributeRows(attributes?: EquipmentUnit['attributes']) {
    const rows = Object.entries(attributes ?? {}).map(([key, value], id) => ({
        id,
        key,
        value: inputValue(value),
    }));

    return rows.length ? rows : [{ id: 0, key: '', value: '' }];
}

export function collectAttributes(
    rows: AttributeRow[],
    original?: EquipmentUnit['attributes'],
) {
    const values = new Map<string, unknown>();

    for (const row of rows) {
        const key = row.key.trim();
        const value = row.value.trim();
        if (!key && !value) continue;
        if (values.has(key)) {
            return { error: 'Each attribute must have a unique key.' };
        }

        const unchanged =
            original &&
            Object.hasOwn(original, key) &&
            inputValue(original[key]) === row.value;
        if (!key || (!value && !unchanged)) {
            return {
                error: 'Enter both a key and a value for each attribute.',
            };
        }

        values.set(key, unchanged ? original[key] : value);
    }

    return { attributes: values.size ? Object.fromEntries(values) : null };
}
