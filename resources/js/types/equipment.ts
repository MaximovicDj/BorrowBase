import type { Category } from './category';
import type { EquipmentUnit } from './equipment-unit';

export type Equipment = {
    id: number;
    name: string;
    category: Category | null;
    description: string | null;
    image: string | null;
    status: boolean;
    created: string | null;
    modelName: 'Equipment';
    equipmentUnits?: EquipmentUnit[];
};
