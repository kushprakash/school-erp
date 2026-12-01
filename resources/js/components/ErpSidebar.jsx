import React, { useEffect, useState } from 'react';
import { ChevronDown, LogOut } from 'lucide-react';

export default function ErpSidebar({
    brandTitle,
    brandSub,
    brandIcon: BrandIcon,
    sections,
    activeKey,
    activeSubKey,
    onSelect,
    onLogout,
    collapsed,
}) {
    const [openDropdown, setOpenDropdown] = useState(activeSubKey ? activeKey : null);
    const [openNested, setOpenNested] = useState(null);

    useEffect(() => {
        if (activeSubKey && activeKey) {
            setOpenDropdown(activeKey);
            // Auto-open nested submenu if activeSubKey is inside a nested group
            for (const section of sections || []) {
                const parent = section.items.find((it) => it.key === activeKey);
                if (parent?.children) {
                    const nestedParent = parent.children.find(
                        (c) => c.children && c.children.some((nc) => nc.key === activeSubKey)
                    );
                    if (nestedParent) {
                        setOpenNested(nestedParent.key);
                    }
                }
            }
        }
    }, [activeKey, activeSubKey, sections]);

    const handleTopClick = (item) => {
        if (item.children && item.children.length > 0) {
            setOpenDropdown((prev) => (prev === item.key ? null : item.key));
        } else {
            setOpenDropdown(null);
            onSelect(item.key, null, item);
        }
    };

    const handleSubClick = (parentItem, subItem, e) => {
        e.stopPropagation();
        if (subItem.children && subItem.children.length > 0) {
            setOpenNested((prev) => (prev === subItem.key ? null : subItem.key));
            return;
        }
        onSelect(parentItem.key, subItem.key, subItem);
    };

    const countVisibleHeight = (children) => {
        let total = 16;
        for (const c of children) {
            total += c.divider ? 32 : 42;
            if (c.children && openNested === c.key) {
                total += c.children.length * 38 + 12;
            }
        }
        return total;
    };

    return (
        <aside className={`sidebar ${collapsed ? 'collapsed' : ''}`}>
            <div className="sidebar-brand-card">
                <div className="sidebar-brand-icon">
                    {BrandIcon ? <BrandIcon size={18} /> : null}
                </div>
                <div className="sidebar-brand-meta">
                    <div className="sidebar-brand-title">{brandTitle}</div>
                    <div className="sidebar-brand-sub">{brandSub}</div>
                </div>
            </div>

            <div className="sidebar-menu">
                {sections.map((section) => (
                    <React.Fragment key={section.label}>
                        <div className="menu-category">{section.label}</div>
                        {section.items.map((item) => {
                            const Icon = item.icon;
                            const hasChildren = Boolean(item.children && item.children.length > 0);
                            const isActive = activeKey === item.key;
                            const isOpen = openDropdown === item.key;

                            return (
                                <React.Fragment key={item.key}>
                                    <div
                                        role="button"
                                        tabIndex={0}
                                        onClick={() => handleTopClick(item)}
                                        onKeyDown={(e) => e.key === 'Enter' && handleTopClick(item)}
                                        className={`menu-item justify-content-between ${isActive ? 'active' : ''}`}
                                    >
                                        <div className="d-flex align-items-center" style={{ minWidth: 0 }}>
                                            {Icon && (
                                                <i className="d-inline-flex align-items-center justify-content-center">
                                                    <Icon size={15} />
                                                </i>
                                            )}
                                            <span>{item.label}</span>
                                        </div>
                                        {hasChildren && !collapsed && (
                                            <ChevronDown
                                                size={12}
                                                className="bi-chevron-down"
                                                style={{
                                                    transform: isOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                                                    transition: 'transform 0.2s ease',
                                                }}
                                            />
                                        )}
                                    </div>

                                    {hasChildren && !collapsed && (
                                        <div
                                            style={{
                                                overflow: 'hidden',
                                                maxHeight: isOpen ? `${countVisibleHeight(item.children)}px` : '0px',
                                                transition: 'max-height 0.22s cubic-bezier(0.4, 0, 0.2, 1)',
                                            }}
                                        >
                                            <div
                                                className="sidebar-submenu-wrap"
                                                style={{ display: 'flex', flexDirection: 'column', gap: '3px', padding: '4px 12px 8px 18px' }}
                                            >
                                                {item.children.map((sub) => {
                                                    if (sub.divider) {
                                                        return (
                                                            <div
                                                                key={sub.key}
                                                                style={{
                                                                    padding: '8px 14px 4px',
                                                                    fontSize: '10.5px',
                                                                    textTransform: 'uppercase',
                                                                    color: '#94a3b8',
                                                                    fontWeight: 700,
                                                                    letterSpacing: '0.6px',
                                                                }}
                                                            >
                                                                {sub.label}
                                                            </div>
                                                        );
                                                    }

                                                    const hasNested = Boolean(sub.children && sub.children.length > 0);
                                                    const isNestedOpen = openNested === sub.key;
                                                    const isSubActive =
                                                        activeSubKey === sub.key ||
                                                        (hasNested && sub.children.some((nc) => nc.key === activeSubKey));

                                                    return (
                                                        <React.Fragment key={sub.key}>
                                                            <div
                                                                role="button"
                                                                tabIndex={0}
                                                                onClick={(e) => handleSubClick(item, sub, e)}
                                                                onKeyDown={(e) => e.key === 'Enter' && handleSubClick(item, sub, e)}
                                                                className={`menu-item justify-content-between ${isSubActive ? 'active' : ''}`}
                                                                style={{
                                                                    padding: '0 14px 0 24px',
                                                                    fontSize: '12.5px',
                                                                    minHeight: '35px',
                                                                    height: '35px',
                                                                    margin: 0,
                                                                    borderRadius: '10px',
                                                                    color: isSubActive ? '#0ea5e9' : '#94a3b8',
                                                                    background: isSubActive ? 'rgba(255, 255, 255, 0.08)' : 'transparent',
                                                                    fontWeight: isSubActive ? 600 : 500,
                                                                    position: 'relative',
                                                                }}
                                                            >
                                                                {isSubActive && !hasNested && (
                                                                    <span
                                                                        style={{
                                                                            position: 'absolute',
                                                                            left: '10px',
                                                                            top: '50%',
                                                                            transform: 'translateY(-50%)',
                                                                            width: '3px',
                                                                            height: '18px',
                                                                            backgroundColor: '#ffffff',
                                                                            borderRadius: '99px',
                                                                        }}
                                                                    />
                                                                )}
                                                                <span>{sub.label}</span>
                                                                {hasNested && (
                                                                    <ChevronDown
                                                                        size={11}
                                                                        style={{
                                                                            transform: isNestedOpen ? 'rotate(180deg)' : 'rotate(0deg)',
                                                                            transition: 'transform 0.2s ease',
                                                                        }}
                                                                    />
                                                                )}
                                                            </div>

                                                            {hasNested && isNestedOpen && (
                                                                <div
                                                                    style={{
                                                                        display: 'flex',
                                                                        flexDirection: 'column',
                                                                        gap: '2px',
                                                                        padding: '2px 0 4px 16px',
                                                                        borderLeft: '1px solid rgba(148,163,184,0.25)',
                                                                        marginLeft: '18px',
                                                                    }}
                                                                >
                                                                    {sub.children.map((nc) => {
                                                                        const isNcActive = activeSubKey === nc.key;
                                                                        return (
                                                                            <div
                                                                                key={nc.key}
                                                                                role="button"
                                                                                tabIndex={0}
                                                                                onClick={(e) => {
                                                                                    e.stopPropagation();
                                                                                    onSelect(item.key, nc.key, nc);
                                                                                }}
                                                                                onKeyDown={(e) => {
                                                                                    if (e.key === 'Enter') {
                                                                                        e.stopPropagation();
                                                                                        onSelect(item.key, nc.key, nc);
                                                                                    }
                                                                                }}
                                                                                className={`menu-item ${isNcActive ? 'active' : ''}`}
                                                                                style={{
                                                                                    padding: '0 12px 0 18px',
                                                                                    fontSize: '12px',
                                                                                    minHeight: '32px',
                                                                                    height: '32px',
                                                                                    margin: 0,
                                                                                    borderRadius: '8px',
                                                                                    color: isNcActive ? '#0ea5e9' : '#94a3b8',
                                                                                    background: isNcActive ? 'rgba(255, 255, 255, 0.08)' : 'transparent',
                                                                                    fontWeight: isNcActive ? 600 : 500,
                                                                                }}
                                                                            >
                                                                                <span>{nc.label}</span>
                                                                            </div>
                                                                        );
                                                                    })}
                                                                </div>
                                                            )}
                                                        </React.Fragment>
                                                    );
                                                })}
                                            </div>
                                        </div>
                                    )}
                                </React.Fragment>
                            );
                        })}
                    </React.Fragment>
                ))}
            </div>

            {onLogout && (
                <div className="p-3 border-top" style={{ borderColor: 'rgba(255,255,255,0.08)' }}>
                    <button
                        type="button"
                        onClick={onLogout}
                        className="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2 text-light"
                        style={{ background: 'rgba(255,255,255,0.08)', border: '1px solid rgba(255,255,255,0.12)' }}
                    >
                        <LogOut size={14} />
                        {!collapsed && <span>Logout</span>}
                    </button>
                </div>
            )}
        </aside>
    );
}
