import { FC } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import { BirdsBackground } from 'widgets/BirdsBackground';
import cls from './HomePage.module.scss';

interface HomePageProps {
    className?: string;
}

export const HomePage: FC<HomePageProps> = ({ className }) => {
    return (
        <div className={classNames(cls.HomePage, {}, [className])}>
            <BirdsBackground />
        </div>
    );
};

export default HomePage;