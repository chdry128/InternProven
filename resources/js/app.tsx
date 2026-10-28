import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { StudentLayout } from './layouts/student-layout';
import '../css/app.css';

const App: React.FC = () => {
  const [currentPath, setCurrentPath] = useState<string>('dashboard');

  return (
    <StudentLayout currentPath={currentPath} onNavigate={setCurrentPath}>
      <div className="flex flex-col gap-4">
        <h1 className="font-headline-lg text-headline-lg text-on-surface">Pathway Frontend Foundation</h1>
        <p className="text-secondary">Stage 1 application foundation is initialized successfully.</p>
      </div>
    </StudentLayout>
  );
};

const container = document.getElementById('app');
if (container) {
  const root = createRoot(container);
  root.render(
    <React.StrictMode>
      <App />
    </React.StrictMode>
  );
}
