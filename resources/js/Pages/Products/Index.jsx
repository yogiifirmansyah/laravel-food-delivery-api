import FlashMessage from '@/Components/FlashMessage';
import PrimaryButton from '@/Components/PrimaryButton';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

export default function Index() {
    const { products, flash } = usePage().props;
    const [flashMessage, setFlashMessage] = useState({ message: '', type: '' });

    useEffect(() => {
        if (flash?.success) {
            setFlashMessage({ message: flash.success, type: 'success' });
        } else if (flash?.error) {
            setFlashMessage({ message: flash.error, type: 'error' });
        }
    }, [flash]);

    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this product?')) {
            router.delete(`/products/delete/${id}`, {
                onSuccess: () =>
                    setFlashMessage({
                        message: 'Product deleted successfully.',
                        type: 'success',
                    }),
            });
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Products
                </h2>
            }
        >
            <Head title="Products" />

            {flashMessage.message && (
                <FlashMessage
                    message={flashMessage.message}
                    type={flashMessage.type}
                    onClose={() => setFlashMessage({ message: '', type: '' })}
                />
            )}

            <div className="px-4 py-8 sm:px-6 lg:px-8">
                <div className="overflow-x-auto rounded-lg bg-white p-6 shadow">
                    <Link href={route('products.create')}>
                        <PrimaryButton className="mb-4">
                            Add Product
                        </PrimaryButton>
                    </Link>

                    <table className="min-w-full divide-y divide-gray-200">
                        <thead className="bg-gray-50">
                            <tr>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    #
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Name
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Ingredients
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Price
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Stock
                                </th>
                                <th className="px-4 py-2 text-left text-sm font-medium uppercase text-gray-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-200 bg-white">
                            {products.map((product, index) => (
                                <tr key={product.id}>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {index + 1}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {product.name}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {product.ingredients.join(', ')}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        Rp. {product.unitPrice}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        {product.soldOut === 0
                                            ? 'Available'
                                            : 'Sold Out'}
                                    </td>
                                    <td className="px-4 py-2 text-sm text-gray-700">
                                        <Link
                                            href={`/products/${product.id}/edit`}
                                            className="mr-2 text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            onClick={() =>
                                                handleDelete(product.id)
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

                    {products.length === 0 && (
                        <p className="mt-4 text-center text-gray-500">
                            No products available.
                        </p>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
