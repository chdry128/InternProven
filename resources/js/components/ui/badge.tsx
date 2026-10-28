import React from 'react';

export interface BadgeProps extends React.HTMLAttributes<HTMLSpanElement> {
  variant?: 'success' | 'warning' | 'error' | 'info' | 'neutral' | 'primary';
  size?: 'sm' | 'md';
  children: React.ReactNode;
}

export const Badge: React.FC<BadgeProps> = ({
  variant = 'neutral',
  size = 'md',
  className = '',
  children,
  ...props
}) => {
  const sizeStyles = {
    sm: 'text-[11px] px-2 py-0.5 leading-none font-medium',
    md: 'text-label-sm px-2.5 py-1 font-medium',
  };

  const variantStyles = {
    success: 'bg-[#E6F4EA] text-[#14533D] border border-[#A6F2D0]/60',
    warning: 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]/60',
    error: 'bg-[#FEE2E2] text-[#B91C1C] border border-[#FECACA]/60',
    info: 'bg-secondary-fixed text-on-secondary-fixed border border-secondary-fixed-dim/60',
    neutral: 'bg-surface-container text-on-surface-variant border border-outline-variant/40',
    primary: 'bg-primary-fixed text-on-primary-fixed border border-primary-fixed-dim/60',
  };

  return (
    <span
      className={`inline-flex items-center gap-1.5 rounded-full ${sizeStyles[size]} ${variantStyles[variant]} ${className}`}
      {...props}
    >
      {children}
    </span>
  );
};
