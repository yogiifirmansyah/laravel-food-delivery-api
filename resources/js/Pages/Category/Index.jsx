/* eslint-disable prettier/prettier */
import FlashMessage from '@/Components/FlashMessage';
import PrimaryButton from '@/Components/PrimaryButton';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Index() {
    const { menuCategories, flash } = usePage().props;
    const [flashMessage, setFlashMessage] = useState({ message: '', type: '' });

    useEffect(() => {
        if (flash?.success) {
            setFlashMessage({ message: flash.success, type: 'success' });
        } else if (flash?.error) {
            setFlashMessage({ message: flash.error, type: 'error' });
        }
    }, [flash]);

    const handleDelete = (id) => {
        console.log(id);
        if (confirm('Are you sure you want to delete this category?')) {
            router.delete(`/menu-categories/delete/${id}`, {
                onSuccess: () =>
                    setFlashMessage({
                        message: 'Category deleted successfully',
                        type: 'success',
                    }),
            });
        }
    };

    return (
        <AuthenticatedLayout>
            <Head title="Categories" />

            {flashMessage.message && (
                <FlashMessage
                    message={flashMessage.message}
                    type={flashMessage.type}
                    onClose={() => setFlashMessage({ message: '', type: '' })}
                />
            )}

            <div className="px-4 py-8 sm:px-6 lg:px-8">
                <div className="overflow-x-auto rounded-lg bg-white p-6 shadow">
                    <Link href={route('menuCategories.create')}>
                        <PrimaryButton className="mb-4">
                            Add Category
                        </PrimaryButton>
                    </Link>

                    <table className="min-w-full divide-y divide-gray-200">
                        <thead className="bg-gray-50">
                            <tr>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    #
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Category Name
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Description
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Display Order
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Is Active
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-200 bg-white">
                            {menuCategories.map((category, index) => (
                                <tr key={category.id}>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {index + 1}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {category.category_name}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {category.description}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {category.display_order}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {category.is_active ? 'True' : 'False'}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        <Link
                                            href={`/menu-categories/${category.id}/edit`}
                                            className="mr-2 text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            onClick={() =>
                                                handleDelete(category.id)
                                            }
                                            className="text-red-600 hover:underline"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>

                    {menuCategories.length === 0 && (
                        <p className="mt-4 text-center text-gray-500">
                            No category available.
                        </p>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
