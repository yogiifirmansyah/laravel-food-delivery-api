/* eslint-disable prettier/prettier */
import { useEffect } from 'react';

export default function FlashMessage({ message, type = 'success', onClose }) {
    useEffect(() => {
        const timer = setTimeout(() => {
            onClose();
        }, 3000); // auto hide after 3 seconds
        return () => clearTimeout(timer);
    }, [onClose]);

    if (!message) return null;

    return (
        <div
            className={`fixed right-4 top-4 rounded px-4 py-2 text-white shadow-lg transition-opacity duration-500 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`}
        >
            {message}
        </div>
    );
}
