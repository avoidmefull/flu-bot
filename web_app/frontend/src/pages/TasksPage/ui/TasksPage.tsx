import React from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import cls from './TasksPage.module.scss';
import { Task } from 'widgets/Task';
import YtIcon from 'shared/assets/icons/YtIcon.svg';
import TgIcon from 'shared/assets/icons/TgIcon.svg';
import currencyIcon from 'shared/assets/icons/currencyIcon.svg';
import { Navbar } from 'widgets/Navbar';

interface TasksPageProps {
    className?: string;
}

const TasksPage: React.FC<TasksPageProps> = ({ className }) => {
    const tasks = [
        { title: 'Subscribe to "name" youtube', points: 90, buttonText: 'Start', Icon: YtIcon },
        { title: 'Subscribe to "name" Telegram', points: 90, buttonText: 'Start', Icon: TgIcon },
        { title: 'Invite 1 friend', points: 60, buttonText: 'Claim', Icon: currencyIcon },
        { title: 'Invite 5 friends', points: 120, buttonText: 'Claim', Icon: currencyIcon },
        { title: 'Invite 10 friends', points: 200, buttonText: 'Claim', Icon: currencyIcon },
        { title: 'Invite 25 friends', points: 1000, buttonText: 'Claim', Icon: currencyIcon },
        { title: 'Invite 50 friends', points: 3000, buttonText: 'Claim', Icon: currencyIcon },
        { title: 'Invite 100 friends', points: 10000, buttonText: 'Claim', Icon: currencyIcon },
    ];

    const handleTaskClick = (task: string) => {
        console.log(`Task clicked: ${task}`);
    };

    return (
        <div className={classNames(cls.TasksPage, {}, [className])}>
            <div className={cls.TasksPageContent}>
                <h1 className={cls.Title}>Tasks</h1>
                <p className={cls.Description}>We’ll reward you immediately with points after each task completion.</p>
                <div className={cls.TaskList}>
                    {tasks.map((task, index) => (
                        <Task
                            key={index}
                            title={task.title}
                            points={task.points}
                            buttonText={task.buttonText}
                            Icon={task.Icon}
                            onClick={() => handleTaskClick(task.title)}
                        />
                    ))}
                </div>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default TasksPage;