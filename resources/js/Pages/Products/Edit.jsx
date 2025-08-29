/* eslint-disable prettier/prettier */
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';

export default function Edit({ product }) {
    const { data, setData, post, processing, errors } = useForm({
        name: product.name || '',
        unitPrice: product.unitPrice || '',
        soldOut: product.soldOut || false,
        ingredients: product.ingredients || [],
        imageUrl: product.imageUrl || null,
        newImage: null,
    });

    const handleAddIngredient = () => {
        setData('ingredients', [...data.ingredients, '']);
    };

    const handleDeleteIngredient = () => {
        if (data.ingredients.length > 0) {
            setData('ingredients', data.ingredients.slice(0, -1));
        }
    };

    const handleIngredientChange = (index, value) => {
        const updated = [...data.ingredients];
        updated[index] = value;
        setData('ingredients', updated);
    };

    const handleImageChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setData({ ...data, newImage: file });
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(`/products/update/${product.id}`);
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold">Edit Product</h2>}
        >
            <Head title="Edit Product" />

            <form
                onSubmit={handleSubmit}
                className="mx-auto mt-8 max-w-5xl space-y-6 rounded bg-white p-6 shadow"
            >
                {/* Name */}
                <div>
                    <label className="mb-1 block">Name</label>
                    <input
                        type="text"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        className="w-full rounded border px-3 py-2"
                    />
                    {errors.name && (
                        <div className="text-sm text-red-500">
                            {errors.name}
                        </div>
                    )}
                </div>

                {/* Price */}
                <div>
                    <label className="mb-1 block">Unit Price</label>
                    <input
                        type="number"
                        value={data.unitPrice}
                        onChange={(e) => setData('unitPrice', e.target.value)}
                        className="w-full rounded border px-3 py-2"
                    />
                    {errors.unitPrice && (
                        <div className="text-sm text-red-500">
                            {errors.unitPrice}
                        </div>
                    )}
                </div>

                {/* Ingredients */}
                <div>
                    <label className="mb-1 block">Ingredients</label>
                    {data.ingredients.map((item, index) => (
                        <input
                            key={index}
                            type="text"
                            value={item}
                            onChange={(e) =>
                                handleIngredientChange(index, e.target.value)
                            }
                            className="mb-2 w-full rounded border px-3 py-2"
                        />
                    ))}

                    {errors &&
                        (() => {
                            // Ambil hanya error yang key-nya diawali "ingredients"
                            const ingredientErrors = Object.keys(errors)
                                .filter((key) => key.startsWith('ingredients'))
                                .map((key) => {
                                    const msg = errors[key];
                                    return Array.isArray(msg)
                                        ? msg.join(', ')
                                        : msg;
                                });

                            // Render list errornya
                            return (
                                ingredientErrors.length > 0 && (
                                    <ul className="mt-1 space-y-1">
                                        {ingredientErrors.map((err, index) => (
                                            <li
                                                key={index}
                                                className="text-sm text-red-500"
                                            >
                                                {err}
                                            </li>
                                        ))}
                                    </ul>
                                )
                            );
                        })()}

                    <div className="flex w-full justify-between">
                        <button
                            type="button"
                            onClick={handleAddIngredient}
                            className="text-sm text-blue-600 hover:underline"
                        >
                            + Add Ingredient
                        </button>

                        {data.ingredients.length > 1 && (
                            <button
                                type="button"
                                onClick={handleDeleteIngredient}
                                className="text-sm text-blue-600 hover:underline"
                            >
                                - Delete Last Ingredient
                            </button>
                        )}
                    </div>
                </div>

                {/* Sold Out */}
                <div>
                    <label className="inline-flex items-center">
                        <input
                            type="checkbox"
                            checked={data.soldOut}
                            onChange={(e) =>
                                setData('soldOut', e.target.checked)
                            }
                        />
                        <span className="ml-2">Sold Out</span>
                    </label>
                </div>

                {/* Image */}
                <div>
                    <label className="mb-1 block">Image</label>
                    {data.imageUrl && !data.newImage && (
                        <img
                            className="mb-2 w-72 rounded-md border border-slate-500 p-2"
                            src={`http://localhost:8000/storage/${data.imageUrl}`}
                            alt=""
                        />
                    )}

                    {data.newImage && (
                        <img
                            className="mb-2 w-72 rounded-md border border-slate-500 p-2"
                            src={URL.createObjectURL(data.newImage)}
                            alt="Preview Gambar Baru"
                        />
                    )}

                    <input
                        type="file"
                        onChange={handleImageChange}
                        className="w-full"
                    />
                    {errors.imageUrl && (
                        <div className="text-sm text-red-500">
                            {errors.imageUrl}
                        </div>
                    )}
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Save Product
                </button>
            </form>
        </AuthenticatedLayout>
    );
}
