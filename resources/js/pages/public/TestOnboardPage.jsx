import React, { useEffect, useState } from 'react';
import SchoolSignupModal from '../../components/SchoolSignupModal';
import { apiRequest } from '../../services/api';

export default function TestOnboardPage() {
    const [plans, setPlans] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        apiRequest('/api/public/plans')
            .then((res) => setPlans(res.plans || []))
            .catch(() => setPlans([]))
            .finally(() => setLoading(false));
    }, []);

    if (loading) {
        return (
            <div className="min-vh-100 d-flex align-items-center justify-content-center bg-light">
                <div className="text-muted fw-semibold">Loading School Provisioning Form...</div>
            </div>
        );
    }

    return (
        <div className="min-vh-100 bg-light">
            <SchoolSignupModal
                open={true}
                bypassPayment={true}
                plans={plans}
                onClose={() => {
                    window.location.href = '/';
                }}
            />
        </div>
    );
}
