export const getServerResponse = async (): Promise<any> => {
    // Simulate a delay
    await new Promise((resolve) => setTimeout(resolve, 1000));

    // Simulated response
    return {
        totalRewards: 300000,  // Change this to test different scenarios
        referrals: [
            {
                name: 'bebra',
                referals: 1,
                currency: 1000,
                img: require('shared/assets/imgs/testAvatar.jpg').default
            },
            {
                name: 'sperm',
                referals: 30,
                currency: 1000000,
                img: require('shared/assets/imgs/testAvatar.jpg').default
            },
            {
                name: 'abobus_monster',
                referals: 3,
                currency: 4000,
                img: require('shared/assets/imgs/testAvatar.jpg').default
            },
        ], // Add referral objects to this array to simulate having referrals
        referralsCount: 3, // Adjust this based on the number of referrals
    };
};