import React from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import { Button, ThemeButton } from 'shared/ui/Button/Button';
import cls from './Task.module.scss';

interface TaskProps {
    title: string;
    points: number;
    buttonText: string;
    Icon: React.VFC<React.SVGProps<SVGSVGElement>>;
    onClick: () => void;
}

export const Task: React.FC<TaskProps> = ({ title, points, buttonText, Icon, onClick }) => {
    return (
        <div className={cls.Task}>
            <div className={cls.Icon}>
                <Icon />
            </div>
            <div className={cls.Content}>
                <h3>{title}</h3>
                <p>+{points} FL</p>
            </div>
            <Button
                className={cls.TaskButton}
                theme={ThemeButton.TASK}
                onClick={onClick}
            >
                {buttonText}
            </Button>
        </div>
    );
};