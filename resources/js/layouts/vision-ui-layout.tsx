import React from 'react';
import { Outlet } from 'react-router-dom';
import VisionUILayout from './VisionUI';

const VisionUILayoutWrapper: React.FC = () => {
  return (
    <VisionUILayout>
      <Outlet />
    </VisionUILayout>
  );
};

export default VisionUILayoutWrapper;
