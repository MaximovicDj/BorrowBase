<?php

namespace App\Enum;

enum PermissionEnum: string
{
    case CategoryViewAny = 'categories.viewAny';
    case CategoryView = 'categories.view';
    case CategoryCreate = 'categories.create';
    case CategoryUpdate = 'categories.update';
    case CategoryDelete = 'categories.delete';
    case CategoryToggleStatus = 'categories.toggle-status';

    case EquipmentViewAny = 'equipment.viewAny';
    case EquipmentView = 'equipment.view';
    case EquipmentCreate = 'equipment.create';
    case EquipmentUpdate = 'equipment.update';
    case EquipmentDelete = 'equipment.delete';
    case EquipmentToggleStatus = 'equipment.toggle-status';

    case EquipmentUnitViewAny = 'equipment_units.viewAny';
    case EquipmentUnitView = 'equipment_units.view';
    case EquipmentUnitCreate = 'equipment_units.create';
    case EquipmentUnitUpdate = 'equipment_units.update';
    case EquipmentUnitDelete = 'equipment_units.delete';

    case RoleViewAny = 'roles.viewAny';
    case RoleView = 'roles.view';
    case RoleCreate = 'roles.create';
    case RoleUpdate = 'roles.update';
    case RoleDelete = 'roles.delete';
    case RoleAssignPermissions = 'roles.assign-permissions';

    case UserViewAny = 'users.viewAny';
    case UserView = 'users.view';
    case UserCreate = 'users.create';
    case UserUpdate = 'users.update';
    case UserDelete = 'users.delete';
    case UserToggleStatus = 'users.toggle-status';
    case UserAssignRoles = 'users.assign-roles';
}
