export type EquipmentUnitStatus = 'available' | 'maintenance' | 'retired';

export type EquipmentUnitOptions = {
    equipments: { id: number; name: string }[];
    statuses: EquipmentUnitStatus[];
};

export type EquipmentUnit = {
    id: number;
    equipment_id: number;
    equipment_name?: string;
    asset_tag: string;
    serial_number: string | null;
    status: EquipmentUnitStatus;
    attributes: Record<string, unknown> | null;
    condition_notes: string | null;
};
