@extends('layouts.admindashboardlayout')

@section('content')
    <style>
        /* Projects Page Styles with Enhanced Animations */
        .projects-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease-out;
        }

        /* Keyframe Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
            animation: slideInLeft 0.8s ease-out;
        }

        .header-content {
            flex: 1;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: #666;
            font-size: 16px;
            margin: 0;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
        }

        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        /* Year Selector */
        .year-selector {
            padding: 12px 20px;
            border: 2px solid #2196f3;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #2196f3;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .year-selector:hover {
            background: #f0f8ff;
        }

        .year-selector:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2);
        }

        .add-project-btn {
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
            position: relative;
            overflow: hidden;
        }

        .add-project-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .add-project-btn:hover::before {
            left: 100%;
        }

        .add-project-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
        }

        .btn-icon {
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.3s ease;
        }

        .add-project-btn:hover .btn-icon {
            transform: rotate(90deg);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
            animation: scaleIn 0.6s ease-out 0.1s backwards;
            transition: all 0.3s ease;
        }

        .filter-section:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            position: relative;
            padding-left: 15px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            border-radius: 2px;
        }

        .filter-controls {
            display: flex;
            gap: 15px;
            align-items: center;
            width: 100%;
        }

        .search-container {
            flex: 2;
            min-width: 0;
            animation: slideInLeft 0.6s ease-out 0.3s backwards;
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            color: #666;
            font-size: 16px;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 48px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background-color: #f8f9fa;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: #2196f3;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
            transform: translateY(-1px);
        }

        .filter-container {
            flex: 1;
            min-width: 180px;
            animation: slideInRight 0.6s ease-out 0.3s backwards;
        }

        .filter-select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
        }

        .filter-select:focus {
            border-color: #2196f3;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
            transform: translateY(-1px);
        }

        /* Project List Section */
        .project-list-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
            overflow: hidden;
            animation: scaleIn 0.6s ease-out 0.2s backwards;
        }

        .project-list-section .section-title {
            padding: 24px 24px 0 24px;
            margin-bottom: 0;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 20px;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
        }

        .projects-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .projects-table th {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: #666;
            border-bottom: 1px solid #f0f0f0;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }

        .projects-table th::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 2s infinite;
        }

        .projects-table td {
            padding: 20px 16px;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: top;
            transition: all 0.3s ease;
        }

        .project-row {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .project-row:nth-child(even) {
            animation-delay: 0.1s;
        }

        .project-row:nth-child(odd) {
            animation-delay: 0.05s;
        }

        .project-row:hover {
            background: linear-gradient(135deg, #f8f9ff, #f0f8ff);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(33, 150, 243, 0.1);
        }

        /* Project Info Column */
        .project-main {
            max-width: 400px;
        }

        .project-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            line-height: 1.4;
            transition: color 0.3s ease;
        }

        .project-row:hover .project-name {
            color: #2196f3;
        }

        .project-description {
            color: #666;
            font-size: 14px;
            margin: 0;
            line-height: 1.4;
        }

        /* Progress Info Column */
        .progress-bar-container {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 120px;
        }

        .progress-bar {
            flex: 1;
            height: 8px;
            background-color: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2196f3, #21cbf3);
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 2s infinite;
        }

        .progress-fill.complete {
            background: linear-gradient(90deg, #4caf50, #45a049);
        }

        .progress-text {
            font-weight: 600;
            color: #333;
            min-width: 35px;
            transition: color 0.3s ease;
        }

        .project-row:hover .progress-text {
            color: #2196f3;
        }

        /* Status Column */
        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .status-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .status-badge:hover::before {
            left: 100%;
        }

        .status-ongoing {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
        }

        .status-completed {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            color: #388e3c;
            box-shadow: 0 2px 8px rgba(56, 142, 60, 0.2);
        }

        .status-delayed {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #d32f2f;
            box-shadow: 0 2px 8px rgba(211, 47, 47, 0.2);
        }

        .status-planning {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #f57c00;
            box-shadow: 0 2px 8px rgba(245, 124, 0, 0.2);
        }

        /* Category Badge Styles */
        .category-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .category-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .category-badge:hover::before {
            left: 100%;
        }

        .category-infrastructure {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #f57c00;
            box-shadow: 0 2px 8px rgba(245, 124, 0, 0.2);
        }

        .category-community_programs {
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
            color: #7b1fa2;
            box-shadow: 0 2px 8px rgba(123, 31, 162, 0.2);
        }

        .category-health_safety {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #c62828;
            box-shadow: 0 2px 8px rgba(198, 40, 40, 0.2);
        }

        .category-education {
            background: linear-gradient(135deg, #e8eaf6, #c5cae9);
            color: #303f9f;
            box-shadow: 0 2px 8px rgba(48, 63, 159, 0.2);
        }

        .category-environment {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            color: #2e7d32;
            box-shadow: 0 2px 8px rgba(46, 125, 50, 0.2);
        }

        .category-other {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            color: #666;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Date Column */
        .date-info {
            color: #333;
            font-weight: 500;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%);
        }

        .action-btn:hover::before {
            width: 100%;
            height: 100%;
        }

        .view-btn {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
        }

        .view-btn:hover {
            background: linear-gradient(135deg, #bbdefb, #90caf9);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
        }

        .comment-btn {
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
            color: #7b1fa2;
        }

        .comment-btn:hover {
            background: linear-gradient(135deg, #e1bee7, #ce93d8);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(123, 31, 162, 0.3);
        }

        .edit-btn {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: #f57c00;
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, #ffe0b2, #ffcc80);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(245, 124, 0, 0.3);
        }

        .delete-btn {
            background: linear-gradient(135deg, #ffebee, #ffcdd2);
            color: #d32f2f;
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #ffcdd2, #ef9a9a);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal-container {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            transform: scale(0.7) translateY(-50px);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-overlay.active .modal-container {
            transform: scale(1) translateY(0);
        }

        .modal-header {
            padding: 24px 24px 16px 24px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .modal-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin: 0;
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border: none;
            background: #f5f5f5;
            border-radius: 50%;
            font-size: 18px;
            color: #666;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-close:hover {
            background: #e0e0e0;
            color: #333;
            transform: rotate(90deg) scale(1.1);
        }

        .modal-body {
            padding: 24px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            animation: slideInLeft 0.6s ease-out backwards;
        }

        .form-row:nth-child(even) {
            animation: slideInRight 0.6s ease-out backwards;
        }

        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            flex: 1 1 100%;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            position: relative;
            padding-left: 12px;
        }

        .form-label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 12px;
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            border-radius: 2px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background-color: #f8f9fa;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #2196f3;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
            transform: translateY(-1px);
        }

        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .modal-footer {
            padding: 16px 24px 24px 24px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #f0f0f0;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .btn-primary,
        .btn-secondary {
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2196f3, #21cbf3);
            color: white;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            color: #666;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #e0e0e0, #d0d0d0);
            color: #333;
            transform: translateY(-1px);
        }

        /* Loading State */
        .loading-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .loading-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #2196f3;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Edit Project Modal Styles */
        .edit-modal-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .progress-section {
            display: flex;
            flex-direction: column;
        }

        .image-upload-section {
            display: flex;
            flex-direction: column;
        }

        .image-upload-area {
            border: 2px dashed #ddd;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .image-upload-area:hover {
            border-color: #2196f3;
            background: #f0f8ff;
        }

        .image-upload-area.dragover {
            border-color: #2196f3;
            background: #e3f2fd;
        }

        .upload-icon {
            font-size: 48px;
            color: #666;
            margin-bottom: 16px;
        }

        .upload-text {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .upload-hint {
            color: #999;
            font-size: 12px;
        }

        .image-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            margin-top: 15px;
            max-height: 200px;
            overflow-y: auto;
        }

        .image-preview {
            position: relative;
            aspect-ratio: 1;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #f0f0f0;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .remove-image {
            position: absolute;
            top: 4px;
            right: 4px;
            background: rgba(244, 67, 54, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .progress-input-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .progress-input {
            flex: 1;
        }

        .progress-display {
            min-width: 40px;
            font-weight: 600;
            color: #2196f3;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .checkbox-container:hover {
            background-color: #f0f8ff;
            border-color: #2196f3;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-container label {
            cursor: pointer;
            font-weight: 500;
            color: #333;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .filter-controls {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .search-container,
            .filter-container {
                flex: none;
                max-width: none;
                min-width: 0;
            }

            .edit-modal-body {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 20px;
                align-items: stretch;
            }

            .header-actions {
                flex-direction: column;
            }

            .projects-container {
                padding: 15px;
            }

            .modal-container {
                width: 95%;
                margin: 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 15px;
            }

            .modal-footer {
                flex-direction: column-reverse;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                justify-content: center;
            }
        }

        /* SweetAlert Custom Styles for Comments */
        .swal-scrollable-content {
            max-height: 600px;
            overflow-y: auto;
        }

        .swal-scrollable-content::-webkit-scrollbar {
            width: 6px;
        }

        .swal-scrollable-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .swal-scrollable-content::-webkit-scrollbar-thumb {
            background: #2196f3;
            border-radius: 10px;
        }

        .swal-scrollable-content::-webkit-scrollbar-thumb:hover {
            background: #1976d2;
        }
    </style>

    <div class="projects-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">Projects</h1>
                <p class="page-subtitle">Manage barangay development projects and track their progress.</p>
            </div>
            <div class="header-actions">
                <select id="yearSelector" class="year-selector">
                    <option value="">Select Year</option>
                </select>
                <button class="add-project-btn" id="addProjectBtn">
                    <span class="btn-icon">+</span>
                    Add Project
                </button>
            </div>
        </div>

        <!-- Search & Filter Section -->
        <div class="filter-section">
            <h3 class="section-title">Search & Filter</h3>
            <div class="filter-controls">
                <div class="search-container">
                    <div class="search-input-wrapper">
                        <span class="search-icon">🔍</span>
                        <input type="text" class="search-input" placeholder="Search projects..." id="searchInput">
                    </div>
                </div>
                <div class="filter-container">
                    <select class="filter-select" id="categoryFilter">
                        <option value="">Filter by category</option>
                        <option value="infrastructure">Infrastructure</option>
                        <option value="community_programs">Community Programs</option>
                        <option value="health_safety">Health & Safety</option>
                        <option value="education">Education</option>
                        <option value="environment">Environment</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="filter-container">
                    <select class="filter-select" id="statusFilter">
                        <option value="">Filter by status</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                        <option value="delayed">Delayed</option>
                        <option value="planning">Planning</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Project List Section -->
        <div class="project-list-section">
            <h3 class="section-title">Project List</h3>

            <div class="table-container">
                <table class="projects-table">
                    <thead>
                        <tr>
                            <th class="col-project">Project</th>
                            <th class="col-category">Category</th>
                            <th class="col-progress">Progress</th>
                            <th class="col-status">Status</th>
                            <th class="col-date">End Date</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="projectsTableBody">
                        <tr>
                            <td colspan="6" class="loading-state">Select a year to view projects...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Project Modal -->
    <div class="modal-overlay" id="addProjectModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title">Add New Project</h2>
                <button class="modal-close" id="closeModal">×</button>
            </div>
            <div class="modal-body">
                <form id="addProjectForm">
                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="projectTitle" class="form-label">Project Title</label>
                            <input type="text" id="projectTitle" name="title" class="form-input"
                                placeholder="Enter project title" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="projectDescription" class="form-label">Description</label>
                            <textarea id="projectDescription" name="description" class="form-textarea" placeholder="Project description"
                                rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="projectCategory" class="form-label">Category</label>
                            <select id="projectCategory" name="category" class="form-select" required>
                                <option value="">Select category</option>
                                <option value="infrastructure">Infrastructure</option>
                                <option value="community_programs">Community Programs</option>
                                <option value="health_safety">Health & Safety</option>
                                <option value="education">Education</option>
                                <option value="environment">Environment</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="projectStatus" class="form-label">Status</label>
                            <select id="projectStatus" name="status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="planning">Planning</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                                <option value="delayed">Delayed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" id="startDate" name="start_date" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" id="endDate" name="end_date" class="form-input" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
                <button type="submit" form="addProjectForm" class="btn-primary">Create Project</button>
            </div>
        </div>
    </div>

    <!-- Edit Project Modal -->
    <div class="modal-overlay" id="editProjectModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title">Edit Project Progress</h2>
                <button class="modal-close" id="closeEditModal">×</button>
            </div>
            <div class="modal-body">
                <div class="edit-modal-body">
                    <div class="progress-section">
                        <form id="editProjectForm">
                            <div class="form-group">
                                <label class="form-label">Project Progress (%)</label>
                                <div class="progress-input-group">
                                    <input type="range" id="progressRange" class="progress-input" min="0"
                                        max="100" value="0">
                                    <span class="progress-display" id="progressDisplay">0%</span>
                                </div>
                                <input type="number" id="progressNumber" name="progress" class="form-input"
                                    min="0" max="100" placeholder="0" style="margin-top: 10px;">
                            </div>

                            <div class="form-group">
                                <label for="editProjectStatus" class="form-label">Project Status</label>
                                <select id="editProjectStatus" name="status" class="form-select" required>
                                    <option value="planning">Planning</option>
                                    <option value="ongoing">Ongoing</option>
                                    <option value="completed">Completed</option>
                                    <option value="delayed">Delayed</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="editStartDate" class="form-label">Start Date</label>
                                <input type="date" id="editStartDate" name="start_date" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Mark as Done</label>
                                <div class="checkbox-container">
                                    <input type="checkbox" id="markAsDone" name="mark_as_done"
                                        style="margin-right: 8px;">
                                    <label for="markAsDone" style="margin: 0; padding-left: 0;">Complete this
                                        project</label>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="image-upload-section">
                        <label class="form-label">Upload Progress Images</label>
                        <div class="image-upload-area" id="imageUploadArea">
                            <div class="upload-icon">📸</div>
                            <div class="upload-text">Click or drag images here</div>
                            <div class="upload-hint">Max 5 images, 2MB each</div>
                            <input type="file" id="imageInput" multiple accept="image/*" style="display: none;">
                        </div>
                        <div class="image-preview-container" id="imagePreviewContainer"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelEditBtn">Cancel</button>
                <button type="submit" form="editProjectForm" class="btn-primary">Update Progress</button>
            </div>
        </div>
    </div>

    <!-- Load Firebase v8 SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    <script>
        // Firebase Config
        const firebaseConfig = {
            apiKey: "AIzaSyC16Iu43RvCJuhE-xV5tq7CAWYbVvub1tw",
            authDomain: "budgettracker-fb865.firebaseapp.com",
            databaseURL: "https://budgettracker-fb865-default-rtdb.firebaseio.com",
            projectId: "budgettracker-fb865",
            storageBucket: "budgettracker-fb865.firebasestorage.app",
            messagingSenderId: "720377155501",
            appId: "1:720377155501:web:cd6e163ba2e25f07cbdb24"
        };

        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const database = firebase.database();

        // Global variables
        let currentYear = new Date().getFullYear();
        let allProjects = {};
        let filteredProjects = {};
        let currentEditingProjectId = null;
        let selectedImages = [];
        let availableYears = [];

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            loadAvailableYears().then(() => {
                if (availableYears.length > 0) {
                    currentYear = availableYears[0];
                    document.getElementById('yearSelector').value = currentYear;
                    loadProjects();
                }
            });
            setupEventListeners();

            setTimeout(() => {
                Swal.fire({
                    title: 'Welcome! 🎉',
                    text: 'Projects management system is ready!',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }, 800);
        });

        // Load available years
        function loadAvailableYears() {
            return new Promise((resolve) => {
                const yearsSet = new Set();
                const currentYearNum = new Date().getFullYear();
                
                // Always include current year
                yearsSet.add(currentYearNum.toString());
                
                // Load years from annual_budget
                database.ref('annual_budget').once('value')
                    .then(snapshot => {
                        snapshot.forEach(child => {
                            yearsSet.add(child.key);
                        });
                        
                        // Also load years from existing projects
                        return database.ref('projects').once('value');
                    })
                    .then(projectsSnapshot => {
                        if (projectsSnapshot.exists()) {
                            projectsSnapshot.forEach(child => {
                                const project = child.val();
                                if (project.year) {
                                    yearsSet.add(project.year.toString());
                                } else if (project.start_date) {
                                    const year = new Date(project.start_date).getFullYear();
                                    yearsSet.add(year.toString());
                                }
                            });
                        }
                        
                        // Convert set to sorted array (newest first)
                        availableYears = Array.from(yearsSet).sort((a, b) => b - a);
                        populateYearSelector();
                        resolve();
                    })
                    .catch((error) => {
                        console.error('Error loading years:', error);
                        // Fallback to current year
                        availableYears = [currentYearNum.toString()];
                        populateYearSelector();
                        resolve();
                    });
            });
        }

        // Populate year selector
        function populateYearSelector() {
            const yearSelector = document.getElementById('yearSelector');
            yearSelector.innerHTML = '<option value="">Select Year</option>';
            
            availableYears.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearSelector.appendChild(option);
            });
        }

        // Load projects from Firebase
        function loadProjects() {
            if (!currentYear) {
                displayNoProjects();
                return;
            }

            const projectsRef = database.ref('projects');
            showLoadingAnimation();

            projectsRef.on('value', (snapshot) => {
                if (snapshot.exists()) {
                    const allProjectsData = snapshot.val();
                    allProjects = {};
                    Object.keys(allProjectsData).forEach(key => {
                        const project = allProjectsData[key];
                        const projectYear = project.year || new Date(project.start_date).getFullYear();
                        if (projectYear == currentYear) {
                            allProjects[key] = project;
                        }
                    });
                    
                    filteredProjects = { ...allProjects };
                    displayProjects(filteredProjects);
                    checkDelayedProjects();
                } else {
                    allProjects = {};
                    filteredProjects = {};
                    displayNoProjects();
                }
            }, (error) => {
                console.error('Error loading projects:', error);
            });
        }

        // Check and update delayed projects
        function checkDelayedProjects() {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            for (const projectId in allProjects) {
                const project = allProjects[projectId];
                const endDate = new Date(project.end_date);
                endDate.setHours(0, 0, 0, 0);
                
                if (endDate < today && project.status !== 'completed' && project.status !== 'delayed') {
                    const projectRef = database.ref(`projects/${projectId}`);
                    projectRef.update({
                        status: 'delayed',
                        updated_at: new Date().toISOString()
                    });
                }
            }
        }

        // Show loading animation
        function showLoadingAnimation() {
            const projectsTableBody = document.getElementById('projectsTableBody');
            projectsTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="loading-state">
                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <div class="loading-spinner"></div>
                            Loading projects for ${currentYear}...
                        </div>
                    </td>
                </tr>
            `;
        }

        // Display projects in the table
        function displayProjects(projects) {
            const projectsTableBody = document.getElementById('projectsTableBody');
            projectsTableBody.innerHTML = '';

            if (Object.keys(projects).length === 0) {
                displayNoProjects();
                return;
            }

            let delay = 0;
            for (const key in projects) {
                if (projects.hasOwnProperty(key)) {
                    const project = projects[key];
                    setTimeout(() => {
                        const row = createProjectRow(key, project);
                        projectsTableBody.appendChild(row);
                    }, delay);
                    delay += 50;
                }
            }
        }

        function createProjectRow(projectId, project) {
            const row = document.createElement('tr');
            row.classList.add('project-row');
            row.setAttribute('data-status', project.status);
            row.setAttribute('data-project-id', projectId);

            const progress = project.progress || 0;
            const categoryDisplayName = formatCategoryName(project.category || 'uncategorized');

            row.innerHTML = `
                <td class="project-info">
                    <div class="project-main">
                        <h4 class="project-name">${escapeHtml(project.title || 'Untitled Project')}</h4>
                        <p class="project-description">${escapeHtml(project.description || 'No description')}</p>
                    </div>
                </td>
                <td class="category-info">
                    <span class="category-badge category-${project.category || 'uncategorized'}">${categoryDisplayName}</span>
                </td>
                <td class="progress-info">
                    <div class="progress-bar-container">
                        <div class="progress-bar">
                            <div class="progress-fill ${progress >= 100 ? 'complete' : ''}" style="width: ${Math.min(progress, 100)}%"></div>
                        </div>
                        <span class="progress-text">${progress}%</span>
                    </div>
                </td>
                <td class="status-info">
                    <span class="status-badge status-${project.status || 'planning'}">${capitalizeFirstLetter(project.status || 'Planning')}</span>
                </td>
                <td class="date-info">${formatDate(project.end_date)}</td>
                <td class="actions-info">
                    <div class="action-buttons">
                        <button class="action-btn view-btn" title="View Details" onclick="viewProject('${projectId}')">👁️</button>
                        <button class="action-btn comment-btn" title="View Comments" onclick="viewComments('${projectId}')">💬</button>
                        <button class="action-btn edit-btn" title="Edit Progress" onclick="editProject('${projectId}')">✏️</button>
                        <button class="action-btn delete-btn" title="Delete" onclick="deleteProject('${projectId}')">🗑️</button>
                    </div>
                </td>
            `;

            return row;
        }

        // Display message when no projects found
        function displayNoProjects() {
            const projectsTableBody = document.getElementById('projectsTableBody');
            projectsTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="loading-state">
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
                            <div style="font-size: 48px;">📋</div>
                            <div>No projects found for ${currentYear}. Click "Add Project" to create your first project.</div>
                        </div>
                    </td>
                </tr>
            `;
        }

        function setupEventListeners() {
            const yearSelector = document.getElementById('yearSelector');
            yearSelector.addEventListener('change', function() {
                currentYear = this.value;
                if (currentYear) {
                    loadProjects();
                }
            });

            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', filterProjects);

            const categoryFilter = document.getElementById('categoryFilter');
            categoryFilter.addEventListener('change', filterProjects);

            const statusFilter = document.getElementById('statusFilter');
            statusFilter.addEventListener('change', filterProjects);

            const addProjectBtn = document.getElementById('addProjectBtn');
            const addProjectModal = document.getElementById('addProjectModal');
            const closeModalBtn = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelBtn');
            const addProjectForm = document.getElementById('addProjectForm');

            addProjectBtn.addEventListener('click', openModal);
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            addProjectModal.addEventListener('click', function(e) {
                if (e.target === addProjectModal) {
                    closeModal();
                }
            });

            addProjectForm.addEventListener('submit', handleFormSubmit);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && addProjectModal.classList.contains('active')) {
                    closeModal();
                }
            });

            setupEditProjectEventListeners();
        }

        // Filter projects
        function filterProjects() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const categoryValue = document.getElementById('categoryFilter').value;
            const statusValue = document.getElementById('statusFilter').value;

            filteredProjects = {};

            for (const key in allProjects) {
                if (allProjects.hasOwnProperty(key)) {
                    const project = allProjects[key];
                    const matchesSearch = !searchTerm ||
                        project.title.toLowerCase().includes(searchTerm) ||
                        project.description.toLowerCase().includes(searchTerm);
                    const matchesCategory = !categoryValue || project.category === categoryValue;
                    const matchesStatus = !statusValue || project.status === statusValue;

                    if (matchesSearch && matchesCategory && matchesStatus) {
                        filteredProjects[key] = project;
                    }
                }
            }

            displayProjects(filteredProjects);

            if (searchTerm || categoryValue || statusValue) {
                const count = Object.keys(filteredProjects).length;
                Swal.fire({
                    title: `${count} project(s) found`,
                    icon: 'info',
                    timer: 1500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
        }

        // Modal functions
        function openModal() {
            if (!currentYear) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Year Selected',
                    text: 'Please select a year first.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            const addProjectModal = document.getElementById('addProjectModal');
            addProjectModal.classList.add('active');
            document.body.style.overflow = 'hidden';

            setTimeout(() => {
                document.getElementById('projectTitle').focus();
            }, 300);
        }

        function closeModal() {
            const addProjectModal = document.getElementById('addProjectModal');
            const addProjectForm = document.getElementById('addProjectForm');
            addProjectModal.classList.remove('active');
            document.body.style.overflow = '';
            addProjectForm.reset();
        }

        // Handle form submission
        function handleFormSubmit(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const projectData = {
                title: formData.get('title').trim(),
                description: formData.get('description').trim(),
                category: formData.get('category'),
                start_date: formData.get('start_date'),
                end_date: formData.get('end_date'),
                status: formData.get('status'),
                progress: 0,
                year: currentYear || new Date(formData.get('start_date')).getFullYear() || new Date().getFullYear(),
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString()
            };

            if (!projectData.title) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Project title is required.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            if (!projectData.category) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Please select a project category.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            if (new Date(projectData.start_date) >= new Date(projectData.end_date)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Dates',
                    text: 'End date must be after start date.',
                    confirmButtonColor: '#2196f3'
                });
                return;
            }

            const submitBtn = document.querySelector('button[type="submit"][form="addProjectForm"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner"></div>Creating...';

            const projectsRef = database.ref('projects');
            projectsRef.push(projectData)
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Project added successfully!',
                        confirmButtonColor: '#2196f3',
                        timer: 2000
                    });
                    closeModal();
                    
                    // Refresh available years and reload projects
                    loadAvailableYears().then(() => {
                        // Set current year to the project's year if different
                        if (projectData.year && projectData.year !== currentYear) {
                            currentYear = projectData.year.toString();
                            document.getElementById('yearSelector').value = currentYear;
                        }
                        loadProjects();
                    });
                })
                .catch((error) => {
                    console.error('Error adding project:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: `Failed to add project: ${error.message}`,
                        confirmButtonColor: '#2196f3'
                    });
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
        }

        // Project action functions
        function viewProject(projectId) {
            const project = allProjects[projectId];
            if (!project) return;
            
            Swal.fire({
                title: project.title,
                html: `
                    <div style="text-align: left; margin: 20px 0;">
                        <div style="margin-bottom: 15px;">
                            <strong>Description:</strong><br>
                            <span style="color: #666;">${escapeHtml(project.description || 'No description')}</span>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong>Category:</strong><br>
                            <span class="category-badge category-${project.category || 'uncategorized'}" style="display: inline-block; margin-top: 5px;">${formatCategoryName(project.category || 'uncategorized')}</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
                            <div>
                                <strong>Status:</strong><br>
                                <span class="status-badge status-${project.status}" style="display: inline-block; margin-top: 5px;">${capitalizeFirstLetter(project.status)}</span>
                            </div>
                            <div>
                                <strong>Progress:</strong><br>
                                <span style="color: #2196f3; font-weight: 600;">${project.progress || 0}%</span>
                            </div>
                            <div>
                                <strong>Start Date:</strong><br>
                                <span style="color: #666;">${formatDate(project.start_date)}</span>
                            </div>
                            <div>
                                <strong>End Date:</strong><br>
                                <span style="color: #666;">${formatDate(project.end_date)}</span>
                            </div>
                        </div>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#2196f3',
                width: '600px'
            });
        }

        // View comments with admin reply capability
        async function viewComments(projectId) {
            const project = allProjects[projectId];
            if (!project) return;
            
            try {
                const snapshot = await database.ref(`projects/${projectId}/comments`).once('value');
                const commentsData = snapshot.val() || {};
                const comments = Object.entries(commentsData)
                    .map(([id, comment]) => ({ id, ...comment }))
                    .sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
                
                let commentsHtml = '';
                
                if (comments.length > 0) {
                    commentsHtml = comments.map(comment => `
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid #7b1fa2;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                <div>
                                    <strong style="color: #7b1fa2; font-size: 1rem;">${escapeHtml(comment.userName || 'Anonymous')}</strong>
                                    <div style="font-size: 0.85rem; color: #6b7280; margin-top: 2px;">${formatDate(comment.timestamp)}</div>
                                </div>
                            </div>
                            <p style="color: #4b5563; margin: 0 0 12px 0; white-space: pre-wrap; line-height: 1.5;">${escapeHtml(comment.text || '')}</p>
                            ${comment.adminReply ? `
                                <div style="background: #e3f2fd; padding: 12px; border-radius: 8px; margin-top: 10px; border-left: 3px solid #2196f3;">
                                    <strong style="color: #1976d2; font-size: 0.9rem;">Admin Reply:</strong>
                                    <p style="color: #424242; margin: 5px 0 0 0; white-space: pre-wrap;">${escapeHtml(comment.adminReply)}</p>
                                    <div style="font-size: 0.75rem; color: #6b7280; margin-top: 5px;">${formatDate(comment.adminReplyTimestamp)}</div>
                                </div>
                            ` : `
                                <button onclick="replyToComment('${projectId}', '${comment.id}')" 
                                    style="background: #2196f3; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.875rem; transition: all 0.3s;">
                                    💬 Reply to this comment
                                </button>
                            `}
                        </div>
                    `).join('');
                } else {
                    commentsHtml = `
                        <div style="text-align: center; padding: 40px; color: #9ca3af;">
                            <div style="font-size: 3rem; margin-bottom: 10px;">💬</div>
                            <p style="font-size: 1.1rem; margin: 0;">No comments yet</p>
                            <p style="font-size: 0.9rem; margin-top: 5px;">Users haven't left any feedback on this project.</p>
                        </div>
                    `;
                }
                
                Swal.fire({
                    title: `💬 Comments: ${project.title}`,
                    html: `
                        <div style="text-align: left; margin: 20px 0; max-height: 600px; overflow-y: auto;">
                            ${commentsHtml}
                        </div>
                    `,
                    confirmButtonColor: '#7b1fa2',
                    confirmButtonText: 'Close',
                    width: '700px',
                    customClass: {
                        htmlContainer: 'swal-scrollable-content'
                    }
                });
            } catch (error) {
                console.error('Error loading comments:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load comments. Please try again.',
                    confirmButtonColor: '#2196f3'
                });
            }
        }

        // Reply to a user comment
        async function replyToComment(projectId, commentId) {
            const { value: replyText } = await Swal.fire({
                title: 'Reply to Comment',
                html: `
                    <textarea id="replyTextarea" 
                        style="width: 100%; min-height: 120px; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; resize: vertical;"
                        placeholder="Type your reply here..."></textarea>
                `,
                confirmButtonText: 'Send Reply',
                confirmButtonColor: '#2196f3',
                showCancelButton: true,
                cancelButtonColor: '#6b7280',
                preConfirm: () => {
                    const text = document.getElementById('replyTextarea').value.trim();
                    if (!text) {
                        Swal.showValidationMessage('Please enter a reply');
                        return false;
                    }
                    return text;
                }
            });

            if (replyText) {
                try {
                    await database.ref(`projects/${projectId}/comments/${commentId}`).update({
                        adminReply: replyText,
                        adminReplyTimestamp: new Date().toISOString()
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Reply Sent!',
                        text: 'Your reply has been added to the comment.',
                        confirmButtonColor: '#2196f3',
                        timer: 2000
                    }).then(() => {
                        // Reload comments
                        viewComments(projectId);
                    });
                } catch (error) {
                    console.error('Error sending reply:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to send reply. Please try again.',
                        confirmButtonColor: '#2196f3'
                    });
                }
            }
        }

        function editProject(projectId) {
            const project = allProjects[projectId];
            if (!project) return;

            document.getElementById('progressRange').value = project.progress || 0;
            document.getElementById('progressNumber').value = project.progress || 0;
            document.getElementById('progressDisplay').textContent = (project.progress || 0) + '%';
            document.getElementById('editProjectStatus').value = project.status || 'planning';
            document.getElementById('editStartDate').value = project.start_date || '';
            document.getElementById('markAsDone').checked = project.status === 'completed';

            document.getElementById('imagePreviewContainer').innerHTML = '';
            selectedImages = [];

            if (project.images) {
                Object.keys(project.images).forEach(imageKey => {
                    const imageData = project.images[imageKey];
                    const imageUrl = imageData.data || imageData;
                    addImagePreview(imageUrl, imageKey, true);
                });
            }

            currentEditingProjectId = projectId;
            document.getElementById('editProjectModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function setupEditProjectEventListeners() {
            const editModal = document.getElementById('editProjectModal');
            const closeEditModal = document.getElementById('closeEditModal');
            const cancelEditBtn = document.getElementById('cancelEditBtn');
            const editForm = document.getElementById('editProjectForm');
            const progressRange = document.getElementById('progressRange');
            const progressNumber = document.getElementById('progressNumber');
            const progressDisplay = document.getElementById('progressDisplay');
            const imageUploadArea = document.getElementById('imageUploadArea');
            const imageInput = document.getElementById('imageInput');
            const markAsDone = document.getElementById('markAsDone');

            function closeEditModalFunc() {
                editModal.classList.remove('active');
                document.body.style.overflow = '';
                selectedImages = [];
                currentEditingProjectId = null;
            }

            closeEditModal.addEventListener('click', closeEditModalFunc);
            cancelEditBtn.addEventListener('click', closeEditModalFunc);

            progressRange.addEventListener('input', (e) => {
                const value = e.target.value;
                progressNumber.value = value;
                progressDisplay.textContent = value + '%';
            });

            progressNumber.addEventListener('input', (e) => {
                const value = Math.min(100, Math.max(0, e.target.value));
                progressRange.value = value;
                progressDisplay.textContent = value + '%';
                e.target.value = value;
            });

            markAsDone.addEventListener('change', (e) => {
                const statusSelect = document.getElementById('editProjectStatus');
                if (e.target.checked) {
                    statusSelect.value = 'completed';
                    progressRange.value = 100;
                    progressNumber.value = 100;
                    progressDisplay.textContent = '100%';
                }
            });

            imageUploadArea.addEventListener('click', () => imageInput.click());
            imageUploadArea.addEventListener('dragover', handleDragOver);
            imageUploadArea.addEventListener('drop', handleDrop);
            imageInput.addEventListener('change', handleImageSelect);
            editForm.addEventListener('submit', handleEditFormSubmit);

            editModal.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditModalFunc();
            });
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.currentTarget.classList.add('dragover');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('dragover');
            const files = Array.from(e.dataTransfer.files).filter(file => file.type.startsWith('image/'));
            processImageFiles(files);
        }

        function handleImageSelect(e) {
            const files = Array.from(e.target.files);
            processImageFiles(files);
        }

        function processImageFiles(files) {
            const maxImages = 5;
            const maxSize = 2 * 1024 * 1024;

            files.forEach(file => {
                if (selectedImages.length >= maxImages) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Too Many Images',
                        text: `Maximum ${maxImages} images allowed.`,
                        confirmButtonColor: '#2196f3'
                    });
                    return;
                }

                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'File Too Large',
                        text: `${file.name} is larger than 2MB.`,
                        confirmButtonColor: '#2196f3'
                    });
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    const imageData = {
                        file: file,
                        dataUrl: e.target.result,
                        id: Date.now() + Math.random()
                    };
                    selectedImages.push(imageData);
                    addImagePreview(e.target.result, imageData.id);
                };
                reader.readAsDataURL(file);
            });
        }

        function addImagePreview(imageSrc, imageId, isExisting = false) {
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewDiv = document.createElement('div');
            previewDiv.className = 'image-preview';
            previewDiv.setAttribute('data-image-id', imageId);
            previewDiv.innerHTML = `
                <img src="${imageSrc}" alt="Preview">
                <button class="remove-image" onclick="removeImagePreview('${imageId}', ${isExisting})" type="button">×</button>
            `;
            previewContainer.appendChild(previewDiv);
        }

        function removeImagePreview(imageId, isExisting = false) {
            selectedImages = selectedImages.filter(img => img.id !== imageId);
            const previewContainer = document.getElementById('imagePreviewContainer');
            const preview = previewContainer.querySelector(`[data-image-id="${imageId}"]`);
            if (preview) {
                preview.remove();
            }
        }

        function handleEditFormSubmit(e) {
            e.preventDefault();

            if (!currentEditingProjectId) return;

            const formData = new FormData(e.target);
            const updateData = {
                progress: parseInt(formData.get('progress')) || 0,
                status: formData.get('status'),
                start_date: formData.get('start_date'),
                updated_at: new Date().toISOString()
            };

            if (document.getElementById('markAsDone').checked) {
                updateData.progress = 100;
                updateData.status = 'completed';
                updateData.completed_at = new Date().toISOString();
            }

            Swal.fire({
                title: 'Updating...',
                text: 'Please wait while we update the project.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            if (selectedImages.length > 0) {
                uploadImages(currentEditingProjectId, updateData);
            } else {
                updateProject(currentEditingProjectId, updateData);
            }
        }

        function uploadImages(projectId, updateData) {
            const imagePromises = selectedImages.map(imageData => {
                return new Promise((resolve, reject) => {
                    const imageRef = database.ref(`projects/${projectId}/images`).push();
                    imageRef.set({
                        data: imageData.dataUrl,
                        uploaded_at: new Date().toISOString(),
                        filename: imageData.file.name
                    }).then(() => {
                        resolve();
                    }).catch(reject);
                });
            });

            Promise.all(imagePromises)
                .then(() => {
                    updateProject(projectId, updateData);
                })
                .catch((error) => {
                    console.error('Error uploading images:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Error',
                        text: 'Failed to upload images. Please try again.',
                        confirmButtonColor: '#2196f3'
                    });
                });
        }

        function updateProject(projectId, updateData) {
            const projectRef = database.ref(`projects/${projectId}`);
            projectRef.update(updateData)
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Project progress updated successfully.',
                        confirmButtonColor: '#2196f3',
                        timer: 2000
                    });

                    document.getElementById('editProjectModal').classList.remove('active');
                    document.body.style.overflow = '';
                    selectedImages = [];
                    currentEditingProjectId = null;
                })
                .catch((error) => {
                    console.error('Error updating project:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update project. Please try again.',
                        confirmButtonColor: '#2196f3'
                    });
                });
        }

        function deleteProject(projectId) {
            const project = allProjects[projectId];
            if (project) {
                Swal.fire({
                    title: 'Are you sure?',
                    html: `You are about to delete "<strong>${project.title}</strong>"<br><small>This action cannot be undone!</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d32f2f',
                    cancelButtonColor: '#666',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Deleting...',
                            text: 'Please wait while we delete the project.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        const projectRef = database.ref(`projects/${projectId}`);
                        projectRef.remove()
                            .then(() => {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'Project has been deleted successfully.',
                                    confirmButtonColor: '#2196f3',
                                    timer: 2000
                                });
                            })
                            .catch((error) => {
                                console.error('Error deleting project:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to delete project. Please try again.',
                                    confirmButtonColor: '#2196f3'
                                });
                            });
                    }
                });
            }
        }

        // Utility functions
        function capitalizeFirstLetter(string) {
            if (!string) return '';
            return string.charAt(0).toUpperCase() + string.slice(1);
        }

        function formatCategoryName(category) {
            const categoryNames = {
                'infrastructure': 'Infrastructure',
                'community_programs': 'Community Programs',
                'health_safety': 'Health & Safety',
                'education': 'Education',
                'environment': 'Environment',
                'other': 'Other',
                'uncategorized': 'Uncategorized'
            };
            return categoryNames[category] || capitalizeFirstLetter(category);
        }

        function formatDate(dateString) {
            if (!dateString) return 'No date set';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            } catch (error) {
                return 'Invalid date';
            }
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }
    </script>
@endsection