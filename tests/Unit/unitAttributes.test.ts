import { describe, expect, it } from 'vite-plus/test';
import {
    attributeRows,
    collectAttributes,
} from '../../resources/js/lib/unitAttributes';

describe('equipment unit attributes', () => {
    it('starts with one empty pair and clears empty attributes', () => {
        const rows = attributeRows(null);
        expect(rows).toHaveLength(1);
        expect(collectAttributes(rows)).toEqual({ attributes: null });
    });

    it('keeps existing value types while adding and removing pairs', () => {
        const original = { charger: false, cores: 8, ROM: '512' };
        const rows = attributeRows(original);
        rows.pop();
        rows.push({ id: 3, key: ' RAM ', value: ' 128gb ' });
        expect(collectAttributes(rows, original)).toEqual({
            attributes: { charger: false, cores: 8, RAM: '128gb' },
        });
    });

    it.each([
        ['RAM', '256gb'],
        ['', '256gb'],
        ['SSD', ''],
    ])('rejects duplicate or incomplete pairs (%s, %s)', (key, value) => {
        const rows = attributeRows({ RAM: '128gb' });
        rows.push({ id: 1, key, value });
        expect(collectAttributes(rows).error).toBeTruthy();
    });
});
