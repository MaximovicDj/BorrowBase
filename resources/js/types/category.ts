export type Category = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    status: boolean;
    created: string | null;
    modelName: 'Category';
};

export type CategoryOption = Pick<Category, 'id' | 'name'>;
