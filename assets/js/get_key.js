dayjs.extend(dayjs_plugin_utc);

function sendEncryptedRequest() {
    const publicKey = "-----BEGIN PUBLIC KEY-----MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQDqQbHCbOyfGCGVNP+ykHCnfsNGSZWDsz/+Z3bLoQXF0nql2suS8NSeTwApELaS3ulNUEA8Rb2rVZ1YdEeHzOeMksJl0MFecNlVTb5IxeHnp/WA/xBYedSnstt8zteMiakIPx0YpR7WIWnqwPicNbJoWrhjalSxAeOZaEI/z4b5IQIDAQAB-----END PUBLIC KEY-----";

    const encryptor = new JSEncrypt();
    encryptor.setPublicKey(publicKey);

    // Tạo dữ liệu cần mã hóa
    const apiKey = encryptor.encrypt(JSON.stringify({
        Date: dayjs().utc().startOf("day").format("YYYY-MM-DD")
    }));

    const fakeKey = encryptor.encrypt(JSON.stringify({
        key: "fakeKey"
    }));
    return apiKey;
}