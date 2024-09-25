export interface UserSchema {
    user: User;
}

export interface User {
    userBaseParametrs: UserBaseParametrs;
    userBalance: UserBalance;
    game: GameSchema;
    friends: Friends;
    tasks: Task[];
    dailyReward: DailyReward;
}

export interface UserBaseParametrs {
    token: string;
    username: string;
    avatar: string;
}

export interface UserBalance {
    balance: number;
    tickets: number;
    timestamp: number;
    farming?: Farming;
}

export interface Farming {
    startTime: number;
    endTime: number;
    earningsRate: number;
    earnings: number;
}

export interface GameSchema {
    status: boolean;
    id?: string;
    message?: string;
}

export interface Friends {
    friendsArray: FriendsArray[];
    claimBalance: FriendsBalance;
    referralToken: string;
    nextPage: string;
}

export interface FriendsArray {
    username: string;
    totalFriends: number;
    balance: number;
    avatar: string;
}

export interface FriendsBalance {
    claimEarnings: number;
    friendPercent: number;
    friendOfFriendPercent: number;
}

export interface Task {
    id: string;
    kind: string;
    type: string;
    icon: string;
    title: string;
    description: string;
    reward: number;
    hidden: boolean;
    status: string;
    socialSubscription?: socialSubscription;
    progressTarget?: progressTarget;
}

export interface socialSubscription {
    url: string;
    openInTelegram: boolean;
}

export interface progressTarget {
    target: number;
    progress: number;
}

export interface DailyReward {
    daysInRow: number;
    reward: Reward;
}

export interface Reward {
    points: number;
    tickets: number;
}
