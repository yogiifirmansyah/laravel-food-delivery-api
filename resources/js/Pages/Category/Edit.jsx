/* eslint-disable prettier/prettier */
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, usePage } from '@inertiajs/react';

export default function Edit() {
    const { menuCategory, menuCategoriesCount } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        category_name: menuCategory.category_name || '',
        description: menuCategory.description || ' ',
        display_order: menuCategory.display_order || 0,
        is_active: menuCategory.is_active || false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();

        post(`/menu-categories/update/${menuCategory.id}`);
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold">Update Category</h2>}
        >
            <Head title="Update Category" />

            <form
                onSubmit={handleSubmit}
                className="mx-auto mt-8 max-w-5xl space-y-6 rounded bg-white p-6 shadow"
            >
                {/* Category Name */}
                <div>
                    <label className="mb-1 block">Category Name</label>
                    <input
                        type="text"
                        value={data.category_name}
                        onChange={(e) =>
                            setData('category_name', e.target.value)
                        }
                        className="w-full rounded border px-3 py-2"
                    />
                    {errors.category_name && (
                        <div className="text-sm text-red-500">
                            {errors.category_name}
                        </div>
                    )}
                </div>

                {/* Description */}
                <div>
                    <label className="mb-1 block">Description</label>
                    <textarea
                        type="text"
                        value={data.description}
                        onChange={(e) => setData('description', e.target.value)}
                        className="w-full rounded border px-3 py-2"
                    />
                    {errors.description && (
                        <div className="text-sm text-red-500">
                            {errors.description}
                        </div>
                    )}
                </div>

                {/* Display Order */}
                <div>
                    <label className="mb-1 block">Display Order</label>
                    <select
                        value={data.display_order}
                        onChange={(e) =>
                            setData('display_order', e.target.value)
                        }
                        className="w-full rounded border px-3 py-2"
                    >
                        {Array.from(
                            { length: menuCategoriesCount },
                            (_, index) => (
                                <option key={index} value={index + 1}>
                                    {index + 1}
                                </option>
                            ),
                        )}
                    </select>
                    {errors.display_order && (
                        <div className="text-sm text-red-500">
                            {errors.display_order}
                        </div>
                    )}
                </div>

                {/* Is Active */}
                <div>
                    <label className="inline-flex items-center">
                        <input
                            type="checkbox"
                            checked={data.is_active}
                            onChange={(e) =>
                                setData('is_active', e.target.checked)
                            }
                        />
                        <span className="ml-2">Is Active</span>
                    </label>
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Update Category
                </button>
            </form>
        </AuthenticatedLayout>
    );
}
