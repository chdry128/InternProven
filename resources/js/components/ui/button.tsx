import React from 'react';

export interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger';
  size?: 'sm' | 'md' | 'lg';
  children: React.ReactNode;
}

export const Button: React.FC<ButtonProps> = ({
  variant = 'primary',
  size = 'md',
  className = '',
  children,
  ...props
}) => {
  const baseStyles =
    'inline-flex items-center justify-center font-medium transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed select-none';

  const sizeStyles = {
    sm: 'text-label-sm px-3 py-1.5 rounded-md gap-1.5',
    md: 'text-label-md px-4 py-2 rounded-lg gap-2',
    lg: 'text-label-lg px-5 py-2.5 rounded-lg gap-2.5',
  };

  const variantStyles = {
    primary:
      'bg-primary-container text-on-primary hover:bg-primary active:bg-primary/95 focus:ring-primary shadow-sm',
    secondary:
      'bg-surface-container-low text-on-surface hover:bg-surface-container active:bg-surface-container-high focus:ring-secondary',
    outline:
      'border border-outline-variant/50 text-on-surface bg-transparent hover:bg-surface-container-low active:bg-surface-container focus:ring-primary',
    ghost:
      'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low active:bg-surface-container focus:ring-secondary',
    danger:
      'bg-error text-on-error hover:bg-error/90 active:bg-error/95 focus:ring-error shadow-sm',
  };

  return (
    <button
      className={`${baseStyles} ${sizeStyles[size]} ${variantStyles[variant]} ${className}`}
      {...props}
    >
      {children}
    </button>
  );
};
