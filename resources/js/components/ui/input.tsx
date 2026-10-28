import React from 'react';

export interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label?: string;
  error?: string;
  hint?: string;
}

export const Input: React.FC<InputProps> = ({
  label,
  error,
  hint,
  id,
  className = '',
  ...props
}) => {
  const inputId = id || (label ? label.toLowerCase().replace(/\s+/g, '-') : undefined);

  return (
    <div className="flex flex-col gap-1.5 w-full">
      {label && (
        <label
          htmlFor={inputId}
          className="font-label-sm text-label-sm text-on-surface font-medium"
        >
          {label}
        </label>
      )}
      <input
        id={inputId}
        className={`w-full h-11 px-3.5 bg-surface-container-lowest border rounded-lg text-body-md text-on-surface placeholder:text-secondary/60 focus:outline-none focus:ring-2 focus:ring-primary-container focus:border-transparent transition-all ${
          error ? 'border-error ring-1 ring-error' : 'border-outline-variant/40'
        } ${className}`}
        {...props}
      />
      {error && <span className="text-body-sm text-error">{error}</span>}
      {hint && !error && <span className="text-body-sm text-secondary">{hint}</span>}
    </div>
  );
};
