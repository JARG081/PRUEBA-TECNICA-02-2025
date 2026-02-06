import React from 'react';
import { render, screen } from '@testing-library/react';
import Input from '../components/Input/Input';

describe('Input Component', () => {
  test('renders input with label', () => {
    render(
      <Input 
        label="Email" 
        value="" 
        onChange={() => {}} 
      />
    );

    expect(screen.getByText(/email/i)).toBeInTheDocument();
    expect(screen.getByRole('textbox')).toBeInTheDocument();
  });

  test('displays error message when error prop is provided', () => {
    const errorMessage = 'This field is required';
    
    render(
      <Input 
        label="Email" 
        value="" 
        onChange={() => {}} 
        error={errorMessage}
      />
    );

    expect(screen.getByText(errorMessage)).toBeInTheDocument();
  });

  test('renders required indicator when required prop is true', () => {
    render(
      <Input 
        label="Email" 
        value="" 
        onChange={() => {}} 
        required={true}
      />
    );

    expect(screen.getByText('*')).toBeInTheDocument();
  });
});
